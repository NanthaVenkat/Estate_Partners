/* Estate Partners — wishlist and project comparison.
   Lists are kept in localStorage; the server turns IDs into markup (inc/project-lists.php). */
(function () {
  "use strict";

  var config = window.epProjectLists;
  if (!config) return;

  var WISHLIST_KEY = "ep_wishlist"; // [12, 34]
  var COMPARE_KEY = "ep_compare"; // { type: "plots", plots: [12], apartments: [], villas: [] }
  var TYPES = ["plots", "apartments", "villas"];

  // WordPress may be set to https while the page is opened with http (common on localhost).
  function sameOrigin(address) {
    var url = new URL(address, window.location.href);
    if (url.hostname === window.location.hostname) url.protocol = window.location.protocol;
    return url;
  }

  /* ---------- Storage (memory only when the browser blocks it) ---------- */
  var memory = {};

  function read(key) {
    try {
      return JSON.parse(localStorage.getItem(key));
    } catch (e) {
      return memory[key] || null;
    }
  }

  function write(key, value) {
    memory[key] = value;
    try {
      localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
      /* private mode or storage full: the list lasts until the page is closed */
    }
  }

  function cleanIds(list) {
    var ids = (Array.isArray(list) ? list : []).map(Number).filter(function (id) {
      return Number.isInteger(id) && id > 0;
    });
    return Array.from(new Set(ids));
  }

  function getWishlist() {
    return cleanIds(read(WISHLIST_KEY));
  }

  function getCompare() {
    var saved = read(COMPARE_KEY) || {};
    var state = { type: TYPES.indexOf(saved.type) > -1 ? saved.type : "plots" };
    TYPES.forEach(function (type) {
      state[type] = cleanIds(saved[type]).slice(0, config.compareMax);
    });
    return state;
  }

  /* ---------- Helpers ---------- */
  function $(selector, root) {
    return (root || document).querySelector(selector);
  }

  function $$(selector, root) {
    return Array.from((root || document).querySelectorAll(selector));
  }

  function toast(message) {
    if (typeof window.showToast === "function") window.showToast(message); // header.php
    announce(message);
  }

  function announce(message) {
    var status = $("[data-list-status]");
    if (status) status.textContent = message;
  }

  function request(action, params) {
    var url = sameOrigin(config.ajaxUrl);
    url.searchParams.set("action", action);
    Object.keys(params).forEach(function (key) {
      url.searchParams.set(key, params[key]);
    });
    return fetch(url, { credentials: "same-origin" })
      .then(function (response) {
        if (!response.ok) throw new Error("HTTP " + response.status);
        return response.json();
      })
      .then(function (json) {
        if (!json.success) throw new Error("Request failed");
        return json.data;
      });
  }

  function compareUrl(type, ids) {
    var url = sameOrigin(config.compareUrl);
    url.searchParams.set("compare_type", type);
    if (ids.length) url.searchParams.set("compare_ids", ids.join(","));
    return url.toString().replace(/%2C/g, ",");
  }

  /* ---------- Buttons and counters, on any page ---------- */
  function syncControls() {
    var wishlist = getWishlist();
    var compare = getCompare();

    $$("[data-wishlist-toggle]").forEach(function (button) {
      button.setAttribute("aria-pressed", String(wishlist.indexOf(Number(button.dataset.wishlistToggle)) > -1));
    });
    $$("[data-compare-toggle]").forEach(function (button) {
      var ids = compare[button.dataset.type] || [];
      button.setAttribute("aria-pressed", String(ids.indexOf(Number(button.dataset.compareToggle)) > -1));
    });
    $$("[data-wishlist-badge]").forEach(function (badge) {
      badge.textContent = wishlist.length;
      badge.hidden = !wishlist.length;
    });
  }

  function toggleWishlist(id) {
    var ids = getWishlist();
    var saved = ids.indexOf(id) > -1;

    if (!saved && ids.length >= config.wishlistMax) {
      toast("You can shortlist up to " + config.wishlistMax + " projects.");
      return;
    }
    write(
      WISHLIST_KEY,
      saved
        ? ids.filter(function (item) {
            return item !== id;
          })
        : ids.concat(id),
    );
    toast(saved ? "Removed from your shortlist" : "Added to your shortlist");
    syncControls();
    if (wishlistPage) wishlistPage.update();
  }

  function toggleCompare(id, type) {
    var state = getCompare();
    var ids = state[type];
    if (!ids) return;
    var chosen = ids.indexOf(id) > -1;

    if (!chosen && ids.length >= config.compareMax) {
      toast("You can compare up to " + config.compareMax + " projects.");
      return;
    }
    state.type = type;
    state[type] = chosen
      ? ids.filter(function (item) {
          return item !== id;
        })
      : ids.concat(id);
    write(COMPARE_KEY, state);
    syncControls();
    if (!chosen || tray.isOpen()) tray.open(type);
    announce(chosen ? "Removed from comparison" : "Added to comparison");
  }

  function share(button) {
    var url = button.dataset.shareUrl;
    if (navigator.share) {
      navigator.share({ title: button.dataset.shareTitle, url: url }).catch(function () {});
    } else if (typeof window.copyToClipboard === "function") {
      window.copyToClipboard(url); // header.php
      toast("Link copied to clipboard!");
    }
  }

  document.addEventListener("click", function (event) {
    var button = event.target.closest("[data-wishlist-toggle], [data-compare-toggle], [data-share-url], [data-enquire], [data-compare-tray-open]");
    if (!button) return;

    if (button.hasAttribute("data-wishlist-toggle")) {
      toggleWishlist(Number(button.dataset.wishlistToggle));
    } else if (button.hasAttribute("data-compare-toggle")) {
      toggleCompare(Number(button.dataset.compareToggle), button.dataset.type);
    } else if (button.hasAttribute("data-compare-tray-open")) {
      openTrayFor(button);
    } else if (button.hasAttribute("data-share-url")) {
      share(button);
    } else {
      // header.php only wires the buttons present at load, so use one of those to open its form.
      var opener = $(".js-open-enquiry-modal");
      if (opener) opener.click();
    }
  });

  /* ---------- "Add a project" dialog, shared by the compare page and the tray ---------- */
  function bindPicker(root, onAdd) {
    function getPicker() {
      return $("[data-compare-picker]", root);
    }

    function add(ids) {
      if (getPicker().open) getPicker().close();
      onAdd(ids);
    }

    function ticked(picker) {
      return $$("[data-picker-item] input:checked", picker).map(function (input) {
        return Number(input.value);
      });
    }

    function syncPicker(picker) {
      var count = ticked(picker).length;
      var full = count >= Number(picker.dataset.free);
      $$("[data-picker-item] input", picker).forEach(function (input) {
        input.disabled = full && !input.checked;
      });
      $("[data-picker-submit]", picker).disabled = !count;
    }

    function openPicker(picker) {
      $$("[data-picker-item]", picker).forEach(function (item) {
        item.hidden = false;
        $("input", item).checked = false;
      });
      $("[data-picker-search]", picker).value = "";
      $("[data-picker-empty]", picker).hidden = true;
      syncPicker(picker);
      picker.showModal();
      $("[data-picker-search]", picker).focus();
    }

    root.addEventListener("click", function (event) {
      var picker = getPicker();
      if (!picker) return;
      if (event.target === picker || event.target.closest("[data-picker-close]")) picker.close(); // the dark area counts too
      else if (event.target.closest("[data-compare-open]")) openPicker(picker);
      else if (event.target.closest("[data-picker-submit]")) add(ticked(picker));
    });

    root.addEventListener("dblclick", function (event) {
      var item = event.target.closest("[data-picker-item]");
      if (item && !$("input", item).disabled) add([Number($("input", item).value)]);
    });

    root.addEventListener("change", function (event) {
      var item = event.target.closest("[data-picker-item]");
      if (item) syncPicker(item.closest("[data-compare-picker]"));
    });

    root.addEventListener("input", function (event) {
      if (!event.target.matches("[data-picker-search]")) return;
      var picker = event.target.closest("[data-compare-picker]");
      var query = event.target.value.trim().toLowerCase();
      var shown = 0;
      $$("[data-picker-item]", picker).forEach(function (item) {
        item.hidden = item.dataset.search.toLowerCase().indexOf(query) === -1;
        if (!item.hidden) shown++;
      });
      $("[data-picker-empty]", picker).hidden = shown > 0;
    });
  }

  /* ---------- "Compare Projects" bar ---------- */
  var tray = (function () {
    var box = null;
    var turn = 0;
    var current = "plots";

    function save(type, ids) {
      var state = getCompare();
      state.type = type;
      state[type] = ids;
      write(COMPARE_KEY, state);
      syncControls();
    }

    function create() {
      box = document.createElement("div");
      box.setAttribute("data-compare-tray", "");
      document.body.appendChild(box);

      bindPicker(box, function (ids) {
        save(current, cleanIds(getCompare()[current].concat(ids)).slice(0, config.compareMax));
        open(current);
      });
      box.addEventListener("click", function (event) {
        var remove = event.target.closest("[data-compare-remove]");
        if (remove) {
          var id = Number(remove.dataset.compareRemove);
          save(
            current,
            getCompare()[current].filter(function (item) {
              return item !== id;
            }),
          );
          open(current);
        } else if (event.target.closest("[data-compare-tray-close]")) {
          close();
        }
      });
    }

    function isOpen() {
      return !!box && box.childElementCount > 0;
    }

    function close() {
      turn++;
      box.textContent = "";
    }

    function open(type) {
      if (!box) create();
      current = type;
      var ticket = ++turn;
      request("ep_compare_tray", { compare_type: type, compare_ids: getCompare()[type].join(",") })
        .then(function (data) {
          if (ticket !== turn) return;
          box.innerHTML = data.html;
          save(data.type, data.ids); // forgets projects that were unpublished
          $("h2", box).focus({ preventScroll: true });
        })
        .catch(function () {
          if (ticket === turn) toast("We could not open the comparison. Please check your connection.");
        });
    }

    return { open: open, isOpen: isOpen };
  })();

  // On a project page the project joins the comparison first.
  function openTrayFor(button) {
    var id = Number(button.dataset.project);
    var state = getCompare();
    if (id && state[button.dataset.type].indexOf(id) === -1) {
      if (state[button.dataset.type].length < config.compareMax) {
        toggleCompare(id, button.dataset.type);
        return;
      }
      toast("You can compare up to " + config.compareMax + " projects. Remove one to add this project.");
    }
    tray.open(button.dataset.type || state.type);
  }

  /* ---------- Filter panel ---------- */
  function createFilters(root) {
    var grid = $(root.dataset.target);
    var template = $("template", root);
    var empty = $("[data-filter-empty]");
    var reset = $("[data-filter-reset]", root);
    var opener = $("[data-filter-open]", root);
    var panel = $("[data-filter-groups]", root);
    if (!grid) return null;

    function cards() {
      return $$("[data-project-card]", grid);
    }

    function values(card, group) {
      return (card.dataset[group] || "").split("|").filter(Boolean);
    }

    function selected(group) {
      return $$('[data-filter-group="' + group + '"] input:checked', root);
    }

    // "Security" matches "24/7 security", and "2027" matches "Dec 2027", but "Lift" does not match "Lifestyle".
    function includesWords(text, words) {
      var plain = function (value) {
        return " " + value.toLowerCase().replace(/[^\p{L}\p{N}.]+/gu, " ").trim() + " ";
      };
      return plain(text).indexOf(plain(words)) > -1;
    }

    function matchesChip(card, group, wanted) {
      return values(card, group).some(function (own) {
        return group === "bhk" ? own === wanted : includesWords(own, wanted);
      });
    }

    // Add chips for values the fixed chips do not cover, keeping what the visitor had ticked.
    function build() {
      ["bhk", "location", "amenities", "handover"].forEach(function (group) {
        var box = $('[data-filter-group="' + group + '"] [data-filter-chips]', root);
        var ticked = selected(group).map(function (input) {
          return input.value;
        });
        $$("[data-extra]", box).forEach(function (chip) {
          chip.remove();
        });
        var fixed = $$("input", box).map(function (input) {
          return input.value;
        });

        var extra = new Set();
        cards().forEach(function (card) {
          values(card, group).forEach(function (value) {
            var covered = fixed.some(function (chip) {
              return group === "bhk" ? chip === value : includesWords(value, chip);
            });
            if (!covered) extra.add(value);
          });
        });

        Array.from(extra)
          .sort(function (a, b) {
            return a.localeCompare(b, undefined, { numeric: true });
          })
          .forEach(function (value) {
            var chip = template.content.firstElementChild.cloneNode(true);
            var input = $("input", chip);
            chip.setAttribute("data-extra", "");
            input.value = value;
            input.checked = ticked.indexOf(value) > -1;
            $("span", chip).textContent = group === "bhk" ? value + " BHK" : value;
            box.appendChild(chip);
          });
      });
    }

    // Groups combine with AND. Inside a group any match is enough, except amenities: all are needed.
    function matches(card) {
      var price = parseFloat(card.dataset.price);
      var budget = selected("budget");
      if (
        budget.length &&
        !budget.some(function (input) {
          return price >= Number(input.dataset.min) && (input.dataset.max === "" || price < Number(input.dataset.max));
        })
      ) {
        return false;
      }

      return ["bhk", "location", "handover", "amenities"].every(function (group) {
        var wanted = selected(group);
        var has = function (input) {
          return matchesChip(card, group, input.value);
        };
        return !wanted.length || (group === "amenities" ? wanted.every(has) : wanted.some(has));
      });
    }

    function apply() {
      var shown = 0;
      cards().forEach(function (card) {
        card.hidden = !matches(card);
        if (!card.hidden) shown++;
      });
      if (empty) empty.hidden = shown > 0;
      reset.hidden = !$("input:checked", root);
      return shown;
    }

    root.addEventListener("change", function () {
      announce(apply() + " projects shown");
    });
    reset.addEventListener("click", function () {
      $$("input:checked", root).forEach(function (input) {
        input.checked = false;
      });
      announce(apply() + " projects shown");
    });
    opener.addEventListener("click", function () {
      var open = panel.toggleAttribute("data-open");
      opener.setAttribute("aria-expanded", String(open));
    });

    return {
      refresh: function () {
        build();
        apply();
      },
    };
  }

  /* ---------- Wishlist page ---------- */
  function createWishlistPage(root) {
    var grid = $("#wishlist-grid", root);
    var filters = createFilters($("[data-list-filters]", root));
    var turn = 0;

    function show(view) {
      ["loading", "error", "results", "empty"].forEach(function (name) {
        $("[data-wishlist-" + name + "]", root).hidden = name !== view;
      });
    }

    function render(ids) {
      $("[data-wishlist-count]", root).textContent = "(" + ids.length + ")";
      syncControls();
      if (ids.length) filters.refresh();
      show(ids.length ? "results" : "empty");
    }

    function update() {
      var ids = getWishlist();
      var current = ++turn;

      // Removed projects just disappear; only new ones need the server.
      $$("[data-project-card]", grid).forEach(function (card) {
        if (ids.indexOf(Number(card.dataset.projectCard)) === -1) card.remove();
      });
      if ($$("[data-project-card]", grid).length === ids.length) {
        render(ids);
        return;
      }

      show("loading");
      request("ep_wishlist", { ids: ids.join(",") })
        .then(function (data) {
          if (current !== turn) return;
          // Forget projects that were unpublished or deleted.
          if (data.ids.length !== ids.length) write(WISHLIST_KEY, data.ids);
          grid.innerHTML = data.html;
          render(data.ids);
        })
        .catch(function () {
          if (current === turn) show("error");
        });
    }

    $("[data-wishlist-retry]", root).addEventListener("click", update);
    update();
    return { update: update };
  }

  /* ---------- Compare page ---------- */
  function createComparePage(root) {
    var board = $("[data-compare-board]", root);
    var error = $("[data-compare-error]", root);
    var params = new URLSearchParams(window.location.search);
    var state = getCompare();
    var turn = 0;

    function sync(type, ids) {
      state = getCompare();
      state.type = type;
      state[type] = ids;
      write(COMPARE_KEY, state);
      window.history.replaceState(null, "", compareUrl(type, ids));
      $$("[data-compare-type]", root).forEach(function (tab) {
        if (tab.dataset.compareType === type) tab.setAttribute("aria-current", "true");
        else tab.removeAttribute("aria-current");
      });
      syncControls();
    }

    function load(type, ids, moveFocus) {
      var current = ++turn;
      board.setAttribute("aria-busy", "true");
      error.hidden = true;

      request("ep_compare", { compare_type: type, compare_ids: ids.join(",") })
        .then(function (data) {
          if (current !== turn) return;
          board.innerHTML = data.html;
          sync(data.type, data.ids);
          var heading = $("[data-compare-heading]", board);
          announce(heading.textContent);
          if (moveFocus) heading.focus({ preventScroll: true });
        })
        .catch(function () {
          if (current === turn) error.hidden = false;
        })
        .finally(function () {
          if (current === turn) board.removeAttribute("aria-busy");
        });
    }

    function add(ids) {
      load(state.type, cleanIds(state[state.type].concat(ids)).slice(0, config.compareMax), true);
    }

    bindPicker(root, add);

    root.addEventListener("click", function (event) {
      var target = event.target.closest("[data-compare-type], [data-compare-add], [data-compare-remove]");
      if (!target) return;

      if (target.hasAttribute("data-compare-type")) {
        event.preventDefault();
        load(target.dataset.compareType, getCompare()[target.dataset.compareType]);
      } else if (target.hasAttribute("data-compare-add")) {
        add([Number(target.dataset.compareAdd)]);
      } else {
        var id = Number(target.dataset.compareRemove);
        load(
          state.type,
          state[state.type].filter(function (item) {
            return item !== id;
          }),
          true,
        );
      }
    });

    /* First view: a shared link wins, otherwise the visitor's saved comparison. */
    var urlType = params.get("compare_type");
    var type = TYPES.indexOf(urlType) > -1 ? urlType : state.type;
    var fromUrl = params.has("compare_ids");
    var ids = fromUrl ? cleanIds(params.get("compare_ids").split(",")) : state[type];
    load(type, ids);
  }

  /* ---------- Start ---------- */
  var wishlistRoot = $("[data-wishlist]");
  var compareRoot = $("[data-compare]");
  var wishlistPage = wishlistRoot ? createWishlistPage(wishlistRoot) : null;
  if (compareRoot) createComparePage(compareRoot);
  syncControls();

  // Cards that other scripts add later (e.g. homepage pagination) get the right heart state too.
  new MutationObserver(function (changes) {
    var added = changes.some(function (change) {
      return Array.from(change.addedNodes).some(function (node) {
        return node.nodeType === 1 && $("[data-wishlist-toggle]", node);
      });
    });
    if (added) syncControls();
  }).observe(document.body, { childList: true, subtree: true });

  // Keep other open tabs in step.
  window.addEventListener("storage", function (event) {
    if (event.key !== WISHLIST_KEY && event.key !== COMPARE_KEY) return;
    syncControls();
    if (wishlistPage && event.key === WISHLIST_KEY) wishlistPage.update();
  });
})();
