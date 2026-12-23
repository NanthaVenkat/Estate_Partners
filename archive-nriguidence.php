<?php

/**
 * NRI Guidance archive.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
	exit;
}
$guide_hero_image = 'https://estatepartners.in/wp-content/uploads/2026/11/nriguidence.png';
$guide_taxonomy  = 'nri_guidance_category';
$guide_title     = __('NRI’s Property Investment & Home Buying', 'estatepartners');
$guide_page_title = $guide_title;
$guide_intro     = '';
$section   = 'py-16 sm:py-20 lg:py-24';
$td   = 'vnktheme-textdomain';
$eyebrow   = 'text-gold font-bold uppercase tracking-[0.18em] text-sm mb-3';
$h2        = 'font-prata text-navy text-3xl sm:text-4xl leading-tight';
$container = 'container mx-auto px-4 sm:px-6 lg:px-8';

$why = array(
	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/11/Personalised-Property-Shortlisting.svg',  'title' => 'Personalised Property Shortlisting',      'text' => 'Discover apartments, villas, plots, and retirement homes based on your budget, preferences, and long-term plans.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/11/Virtual-Property-Exploration.svg',        'title' => 'Virtual Property Exploration', 'text' => 'Explore available project information, layouts, floor plans, photographs, and videos remotely. Arrange virtual walkthroughs where available.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/11/Buying-Process-Guidance.svg', 'title' => 'Buying Process Guidance', 'text' => 'Understand the steps involved in purchasing property in India, including documentation, payment procedures, registration, and applicable legal requirements.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/EndtoEndSupport.svg',     'title' => 'Assistance Throughout Your Journey', 'text' => 'Get support coordinating project visits, connecting with relevant professionals, and understanding the next steps from initial enquiry to purchase.'),
);

$apart = array(
	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-24.svg',      'title' => 'Investing for the Future',      'text' => 'Explore apartments, villas, and plots based on your investment horizon, budget, location preferences, and risk tolerance.
Understand the potential for rental income, long-term ownership, and resale, while considering ongoing costs and market conditions.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/11/Planning-Your-Return-to-India.svg', 'title' => 'Planning Your Return to India', 'text' => "Find a home that supports your future lifestyle, whether you're planning to relocate in a few years or looking for a place to stay during your visits.
Explore residential options based on your preferred location, family requirements, and expected timeline."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-2.svg',   'title' => 'Securing a Home for Your Family',         'text' => "Explore apartments and villas that suit your family's space, comfort, accessibility, and lifestyle requirements.
Whether you're buying for your parents, spouse, children, or the whole family, start with a clear understanding of what matters most."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/11/Planning-for-Retirement.svg',        'title' => 'Planning for Retirement',      'text' => 'Discover residential options in Coimbatore that fit your preferences for everyday convenience, access to healthcare, connectivity, and community living.
Choose a home that supports the lifestyle you envision for your later years.'),
);

$steps = array(
	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-13.svg',          'title' => "Tell Us What You're Looking For",      'text' => "Share your property preferences, budget, preferred location, and purpose of buying. We'll understand your requirements and help identify suitable property options."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-13.svg', 'title' => 'Explore Suitable Properties',    'text' => 'Explore apartments, villas, plots, and retirement homes that match your needs. Compare project details, amenities, locations, configurations, and available pricing.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-11.svg',             'title' => 'Arrange a Virtual or On-Site Visit',  'text' => 'Explore shortlisted properties through photos, videos, or virtual tours. You can also arrange an in-person visit or request remote viewing options.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-8.svg',           'title' => 'Review Documents and Purchase Details',        'text' => "Understand property documents, approvals, ownership details, payment schedules, and agreement terms. Consider independent legal advice before proceeding with your purchase."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-1.svg',    'title' => 'Understand Payments and Financing',         'text' => "Review the payment schedule, banking requirements, and applicable taxes. If you need a home loan, check your eligibility and available financing options."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-9.svg',    'title' => 'Complete the Purchase Formalities',     'text' => "Proceed with the agreement, registration, and other required formalities after completing the necessary checks. The process may vary based on your property and residency status."),
);

$verify = array(
	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-7.svg', 'title' => 'Your Purpose for Buying',         'text' => 'Are you buying for personal use, rental income, future relocation, or long-term ownership? Your intended use influences the property type, location, budget, and ownership costs you should evaluate.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-6.svg',        'title' => 'Budget and Total Ownership Costs',   'text' => 'Look beyond the advertised property price. Consider applicable stamp duty, registration charges, taxes, maintenance, insurance where relevant, financing costs, and other transaction expenses. Request a detailed cost breakdown before committing.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-5.svg',      'title' => 'Location and Connectivity',          'text' => "Assess the project's proximity to workplaces, healthcare facilities, educational institutions, transport links, and everyday services. Compare actual travel times and neighbourhood infrastructure."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-2.svg', 'title' => 'Rental and Resale Considerations',           'text' => "If you're buying as an investment, assess local rental demand, comparable rents, vacancy risk, ongoing management expenses, and potential resale considerations. Neither rental income nor property appreciation is guaranteed."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-3.svg',  'title' => 'Legal Documents and Approvals',                  'text' => "Arrange appropriate due diligence on the property title, ownership, approvals, agreements, and other applicable documents. Seek independent legal advice before paying a substantial advance or signing an agreement.
"),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-4.svg',   'title' => 'Remote Ownership and Management',           'text' => 'Consider who will handle maintenance, tenant coordination, repairs, property inspections, and other responsibilities while you are abroad. Understand which services are available and whether additional professional or property-management support is required.'),
);

$checklist = array(
	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-7.svg', 'title' => 'Identity and Residency Documentation',         'text' => 'Understand which identity documents, passport details, address proofs, and residency-related documents may be required for your transaction. The exact requirements depend on your circumstances and the relevant parties.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-6.svg',        'title' => 'Banking and Payment Arrangements',   'text' => 'Confirm the permitted payment routes, applicable banking requirements, and any rules governing the source and movement of funds. Discuss your situation with your bank or an appropriately qualified professional.'),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-5.svg',      'title' => 'Property Documents and Legal Verification',          'text' => "Arrange a review of the property's title, applicable approvals, ownership history, agreement terms, and other documents relevant to the transaction. Do not rely solely on marketing materials when making a purchase decision."),

	array('icon' => 'https://estatepartners.in/wp-content/uploads/2026/10/about-icons-2.svg', 'title' => 'Tax and Registration Requirements',           'text' => "Understand the applicable tax treatment, registration charges, reporting obligations, and any requirements arising from your residency status. Consult a qualified legal or tax professional for advice specific to your transaction."),
);

$faqs = array(
	array(
		'q' => 'Can NRIs buy property in Coimbatore?',
		'a' => 'Eligibility depends on your citizenship, residency status, the type of property, and the applicable regulations. NRIs who are eligible under Indian law can generally purchase residential and commercial property, subject to relevant restrictions. Certain categories, including agricultural land, plantation property, and farmhouses, are subject to specific restrictions and exceptions. Seek advice for your circumstances before proceeding.'
	),

	array(
		'q' => 'Can I purchase property in India while living abroad?',
		'a' => 'Eligible buyers can arrange many parts of the property-buying process from abroad. However, documentation, execution of agreements, registration, and other formalities depend on the transaction. Confirm the applicable procedures with your legal adviser and the relevant authorities.'
	),

	array(
		'q' => 'What types of property can I explore in Coimbatore?',
		'a' => 'You can explore apartments, villas, and residential plots based on your eligibility, budget, and requirements. You may also consider suitable homes for future relocation or retirement.'
	),

	array(
		'q' => 'Can I buy property in India for rental income?',
		'a' => 'Potentially, yes, subject to your eligibility and the applicable rules. Before purchasing, evaluate local rental demand, achievable rents, vacancy risk, maintenance expenses, taxes, and property-management arrangements. Rental income is not guaranteed.'
	),

	array(
		'q' => 'What documents should I review before buying property?',
		'a' => 'The relevant documents may include identity and residency documents, property title records, applicable approvals, sale agreements, and transaction-related paperwork. The precise requirements vary, so obtain independent legal advice.'
	),

	array(
		'q' => 'Can I get a home loan in India as an NRI?',
		'a' => 'Some Indian financial institutions offer home loans to eligible NRIs. Eligibility, documentation, interest rates, loan amounts, and repayment conditions vary by lender and applicant. Contact the lender directly to confirm the terms.'
	),

	array(
		'q' => 'How can I manage my property while living abroad?',
		'a' => 'Depending on the arrangements available, you may manage the property through a trusted representative or a professional property-management service. Agree on responsibilities, reporting, maintenance, tenant management, and fees in advance.'
	),

	array(
		'q' => 'Is Coimbatore suitable for a future home or retirement?',
		'a' => 'Coimbatore may suit buyers looking for a combination of residential neighbourhoods, healthcare facilities, educational institutions, and connectivity. Your choice should depend on the specific location, accessibility, budget, and personal requirements.'
	),

	array(
		'q' => 'What additional costs should I consider when buying property?',
		'a' => 'Depending on the transaction, additional costs may include stamp duty, registration charges, taxes, legal fees, maintenance charges, financing costs, and other applicable expenses. Request a detailed cost breakdown before making a commitment.'
	),

	array(
		'q' => 'How do I get started with Estate Partners?',
		'a' => 'Share your property preferences, budget, and purpose of purchase through the enquiry form. The team can then help you understand relevant property options and the next steps.'
	),
);

get_header();
?>
<main id="primary" class="site-main font-poppins text-[#3a3a3a]">
	<section
		class="relative flex min-h-[380px] items-center justify-end bg-cover bg-center text-white before:absolute before:inset-0 before:bg-[linear-gradient(90deg,rgba(0,0,0,0)_30%,rgba(0,0,0,0.6)_100%)] max-[640px]:before:bg-black/55 before:content-[''] max-[640px]:min-h-[280px] max-[640px]:justify-center"
		style="background-image: url('<?php echo esc_url($guide_hero_image); ?>');">
		<div class="relative mr-[6%] w-[min(560px,90%)] max-[640px]:m-0">
			<h1 class="mb-2.5 font-prata text-5xl font-normal text-white max-[640px]:text-[34px]">
				<?php echo esc_html($guide_page_title); ?>
			</h1>
			<?php if ($guide_intro): ?>
				<p class="m-0 text-xl leading-[1.4]"><?php echo esc_html($guide_intro); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<!-- ======================= ABOUT ======================= -->
	<section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
		<div class="container mx-auto px-4 sm:px-6 lg:px-8 ">

			<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

				<div class="reveal sm:text-lg text-body">
					<p class="section-eyebrow mb-3">Right property</p>
					<h2 class="section-title">Your Home in India Begins with the Right Property.</h2>
					<p class="mt-5 leading-relaxed">Living abroad shouldn't keep you from owning a home in India. Explore apartments, villas, plots, and retirement homes in Coimbatore with personalised property guidance from Estate Partners. From shortlisting the right property to understanding the buying process, we help you make informed decisions from wherever you are.</p>

					<a href="https://estatepartners.in/all-projects/" class="mt-5 inline-flex items-center justify-center px-6 w-max sm:px-10 py-2 gap-2 bg-gold-dark rounded-lg text-white text-center w-full font-semibold transition-colors">
						<span>Explore Properties</span>
						<i class="fa-solid fa-arrow-right text-sm"></i>
					</a>
				</div>

				<div class="reveal relative">
					<div class="rounded-2xl overflow-hidden shadow-xl">
						<img src="https://estatepartners.in/wp-content/uploads/2026/11/NRIImages-2.jpg" alt="Property agreement signing with Estate Partners guidance" class="w-full h-[26.25rem] sm:h-[32.5rem] object-cover" loading="lazy" />
					</div>
					<!-- <div class="absolute -bottom-6 left-5 sm:left-8 bg-ink text-white rounded-2xl px-6 py-5 shadow-xl flex items-center gap-4">
						<span class="w-12 h-12 rounded-full bg-gold inline-flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-headset"></i></span>
						<span>
							<span class="block font-prata text-2xl leading-none">24/7</span>
							<span class="block text-xs text-white/70 mt-1 tracking-wide">Buyer support, always</span>
						</span>
					</div> -->
				</div>
			</div>
			<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-6 bg-[#B3814E33] p-4 rounded-xl text-[#B3814E] text-sm sm:text-base font-semibold mt-12">
				<div class="py-3 px-6 rounded-xl bg-white flex gap-4 items-center">
					<img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-16.svg" alt="" class="w-10 h-10">
					<span>Property options tailored to your goals</span>
					<i class="fa-solid fa-arrow-right text-lg"></i>
				</div>

				<div class="py-3 px-6 rounded-xl bg-white flex gap-4 items-center">
					<img src="https://estatepartners.in/wp-content/uploads/2026/11/Guidance.svg" alt="" class="w-10 h-10">
					<span>Guidance throughout your buying journey</span>
					<i class="fa-solid fa-arrow-right text-lg"></i>
				</div>

				<div class="py-3 px-6 rounded-xl bg-white flex gap-4 items-center">
					<img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-16.svg" alt="" class="w-10 h-10">
					<span>Assistance for overseas property enquiries</span>
					<i class="fa-solid fa-arrow-right text-lg"></i>
				</div>

				<a href="tel:+917092958830" class="py-3 px-6 rounded-xl flex gap-4 items-center bg-navy text-white">
					<i class="fa-solid fa-phone text-2xl"></i>
					<span class="flex gap-0 flex-col">Talk to an NRI Property Expert <span class="font-normal">Enquire Now</span></span>
				</a>
			</div>
		</div>
	</section>

	<!-- ======================= WHY CHOOSE (Swiper) ======================= -->
	<section class="bg-brand-cream <?php echo esc_attr($section); ?>">
		<div class="<?php echo esc_attr($container); ?>">
			<h2 class="reveal <?php echo esc_attr($h2); ?> text-center"><?php esc_html_e("Buy Property in India, Even When You're Miles Away.", $td); ?></h2>
			<p class="reveal mt-3 text-center text-sm text-body"><?php esc_html_e("Managing a property purchase from another country can feel complicated when you cannot visit every project, meet every representative, or handle every step in person.
Estate Partners helps NRIs explore property opportunities in Coimbatore with personalised guidance based on their requirements. Whether you're planning to invest, secure a home for your family, or prepare for a future return to India, our team can help you understand your options and navigate the next steps. From property shortlisting to coordinating site visits and explaining the purchase process, we help make your property search more convenient, informed, and organised.", $td); ?></p>

			<div class="swiper why-swiper-nri mt-10 sm:mt-12 !py-2" style="--swiper-theme-color:#b3814e;">
				<div class="swiper-wrapper">
					<?php foreach ($why as $i => $item) : ?>
						<div class="swiper-slide !h-auto">
							<article class="why-card group h-full rounded-2xl border border-ink-line bg-white p-7 text-body shadow-sm transition-colors duration-300 hover:bg-gold hover:border-gold hover:text-white hover:shadow-xl">
								<span class="w-12 h-12 rounded-full bg-gold-pale text-gold inline-flex items-center justify-center text-lg transition-colors group-hover:bg-white/20 group-hover:text-white">
									<img src="<?php echo esc_url($item['icon']); ?>" alt="<?php echo esc_attr($item['title']); ?>" class="w-12 h-12" loading="lazy" />
								</span>
								<h3 class="mt-5 text-lg font-semibold text-navy transition-colors group-hover:text-white"><?php echo esc_html($item['title']); ?></h3>
								<p class="mt-3 text-sm leading-relaxed"><?php echo esc_html($item['text']); ?></p>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="swiper-pagination !static mt-8"></div>
			</div>
		</div>
	</section>

	<!-- ======================= WHAT SETS US APART ======================= -->
	<section class="<?php echo esc_attr($section); ?>">
		<div class="<?php echo esc_attr($container); ?> grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
			<!-- <div class="reveal rounded-2xl overflow-hidden shadow-xl">
				<img src="https://estatepartners.in/wp-content/uploads/2026/10/about-us-1.png" alt="<	?php esc_attr_e('Handing over the keys to a new home', $td); ?>" class="w-full h-[22.5rem] sm:h-[32.5rem] object-cover" loading="lazy" />
			</div> -->
			<div class="reveal relative h-full">
				<div class="reveal relative rounded-2xl overflow-hidden h-full min-h-[26.25rem] bg-cover bg-center" style="background-image: url('https://estatepartners.in/wp-content/uploads/2026/11/NRIImages-3.jpg');">
					<!-- <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-5.png" alt="Property agreement signing with Estate Partners guidance" class="w-full h-full min-h-[26.25rem] object-cover" loading="lazy" /> -->
				</div>
			</div>
			<div class="reveal">
				<h2 class="<?php echo esc_attr($h2); ?> text-start"><?php esc_html_e("What Are You Planning for Your Future in India?", $td); ?></h2>
				<p class="reveal mt-3 text-sm text-body"><?php esc_html_e("Every NRI has a different reason for owning property in India. Whether you're building an investment portfolio, planning a future move, or securing a home for your family, explore property options that align with your goals.", $td); ?></p>
				<div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-8 text-body">
					<?php foreach ($apart as $item) : ?>
						<div class="border-b pb-4 border-gold">
							<span class="w-12 h-12 inline-flex items-center justify-center text-xl">
								<img src="<?php echo esc_attr($item['icon']); ?>" alt="<?php echo esc_html($item['title']); ?>" class="w-full h-full">
							</span>
							<h3 class="mt-4 text-lg font-semibold text-gold-dark"><?php echo esc_html($item['title']); ?></h3>
							<p class="mt-2 text-sm sm:text-base leading-relaxed"><?php echo esc_html($item['text']); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- ======================= PROCESS (Swiper) ======================= -->
	<section class="<?php echo esc_attr($section); ?>">
		<div class="<?php echo esc_attr($container); ?>">
			<div class="reveal text-center">
				<p class="<?php echo esc_attr($eyebrow); ?>"><?php esc_html_e('Process', $td); ?></p>
				<h2 class="<?php echo esc_attr($h2); ?>"><?php esc_html_e('From Overseas Enquiry to Property Ownership', $td); ?></h2>
				<p class="mt-3 text-sm sm:text-base text-body"><?php esc_html_e("Buying property in India while living abroad doesn't have to begin with a flight home. Start by understanding your requirements, explore suitable properties remotely, and plan your purchase with the right information and professional guidance. Our team can help you understand the process and coordinate the next steps based on your property choice and individual circumstances.", $td); ?></p>
			</div>

			<div class="swiper process-swiper process-swiper-nri mt-10 sm:mt-14" style="--swiper-theme-color:#b3814e;">
				<div class="swiper-wrapper">
					<?php foreach ($steps as $i => $step) : ?>
						<div class="swiper-slide !flex flex-col text-center !h-auto shadow-sm last:border-r-0 px-5 text-body">
							<p class="text-xs font-bold tracking-[0.18em] text-navy "><?php echo esc_html(sprintf('STEP %d', $i + 1)); ?></p>
							<span class="rounded-full inline-flex item-center justify-center p-3 bg-white shadow-sm w-14 h-14 mx-auto mt-4">
								<img src="<?php echo esc_url($step['icon']); ?>" alt="<?php echo esc_attr($step['title']); ?>" class="w-full h-full" loading="lazy" />
							</span>
							<h3 class="mt-4 text-sm font-bold uppercase tracking-wide text-navy"><?php echo esc_html($step['title']); ?></h3>
							<p class="mt-3 text-sm leading-relaxed pb-3"><?php echo esc_html($step['text']); ?></p>

							<div class="mt-auto border-b-2 border-navy h-2"></div>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="swiper-pagination !static mt-8"></div>
			</div>
		</div>
	</section>

	<!-- ============ SECTION START ============ -->
	<section id="invest" class="pt-16 sm:pt-20 overflow-hidden">
		<div class="container mx-auto px-4 sm:px-6 lg:px-8">

			<!-- Heading -->
			<div class="text-center">
				<p class="<?php echo esc_attr($eyebrow); ?>"><?php esc_html_e('coimbatore', $td); ?></p>
				<h2 class="section-title">A City to Invest In, Live In, and Call Home</h2>
				<p class="mt-4 text-sm sm:text-base leading-relaxed text-muted">
					Coimbatore offers a strong mix of industries, education, healthcare, and connectivity. With diverse residential options, it is a city worth considering for your family's future and property investment.
				</p>
			</div>

			<!-- Woman in the middle, three points each side -->
			<div class="mt-10 lg:mt-12 grid lg:grid-cols-[1fr_auto_1fr] gap-x-10 gap-y-8 items-end">

				<!-- Woman (first on mobile, centre on desktop) -->
				<div class="lg:col-start-2 lg:row-start-1 flex justify-center self-end">
					<img src="https://estatepartners.in/wp-content/uploads/2026/11/apartment-page-8.png" alt="Smiling home buyer" class="max-w-[32.5rem] h-auto object-contain block" loading="lazy" />
				</div>

				<!-- LEFT column: text right-aligned, gold bar on the right.
           The lg:mr-* values create the curved/staggered look. -->
				<ul class="lg:col-start-1 lg:row-start-1 grid sm:grid-cols-2 lg:grid-cols-1 gap-8 lg:gap-0 lg:self-stretch lg:flex lg:flex-col lg:justify-between lg:pt-2 space-y-6 pb-6 lg:pb-20">
					<li class="lg:self-end lg:mr-0">
						<div class="lg:text-right border-l-4 lg:border-l-0 lg:border-r-4 border-gold pl-4 lg:pl-0 lg:pr-4 max-w-xs lg:ml-auto">
							<h3 class="font-semibold text-lg text-navy">A Diverse Industrial Economy</h3>
							<p class="mt-2 text-xs leading-5 text-muted">A strong presence in manufacturing, textiles, engineering, and pumps supports employment and residential demand.</p>
						</div>
					</li>
					<li class="lg:self-end lg:mr-9">
						<div class="lg:text-right border-l-4 lg:border-l-0 lg:border-r-4 border-gold pl-4 lg:pl-0 lg:pr-4 max-w-xs lg:ml-auto">
							<h3 class="font-semibold text-lg text-navy">Established Healthcare Facilities</h3>
							<p class="mt-2 text-xs leading-5 text-muted">Reputed hospitals and medical centres make Coimbatore a convenient choice for families and retirees.</p>
						</div>
					</li>
					<li class="lg:self-end lg:mr-12">
						<div class="lg:text-right border-l-4 lg:border-l-0 lg:border-r-4 border-gold pl-4 lg:pl-0 lg:pr-4 max-w-xs lg:ml-auto">
							<h3 class="font-semibold text-lg text-navy">Connectivity to Major Destinations</h3>
							<p class="mt-2 text-xs leading-5 text-muted">With an international airport, railway network, and road connectivity, Coimbatore offers convenient access to major cities.</p>
						</div>
					</li>
				</ul>

				<!-- RIGHT column: text left-aligned, gold bar on the left -->
				<ul class="lg:col-start-3 lg:row-start-1 grid sm:grid-cols-2 lg:grid-cols-1 gap-8 lg:gap-0 lg:self-stretch lg:flex lg:flex-col lg:justify-between lg:pt-2 space-y-6 pb-16 sm:pb-20">
					<li class="lg:self-start lg:ml-0">
						<div class="border-l-4 border-gold pl-4 max-w-xs">
							<h3 class="font-semibold text-lg text-navy">A Growing Business and IT Ecosystem</h3>
							<p class="mt-2 text-xs leading-5 text-muted">Expanding IT parks and business hubs create employment opportunities and support residential growth.</p>
						</div>
					</li>
					<li class="lg:self-start lg:ml-6">
						<div class="border-l-4 border-gold pl-4 max-w-xs">
							<h3 class="font-semibold text-lg text-navy">Education and Family Living</h3>
							<p class="mt-2 text-xs leading-5 text-muted">Quality schools, colleges, and higher education institutions make Coimbatore suitable for families and students.</p>
						</div>
					</li>
					<li class="lg:self-start lg:ml-8">
						<div class="border-l-4 border-gold pl-4 max-w-xs">
							<h3 class="font-semibold text-lg text-navy">A Choice of Residential Environments</h3>
							<p class="mt-2 text-xs leading-5 text-muted">From established neighbourhoods to emerging growth areas, Coimbatore offers homes to suit different preferences and budgets.</p>
						</div>
					</li>
				</ul>

			</div>
		</div>
	</section>

	<section id="smart-choice" class="py-12 sm:py-16">
		<div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
			<div class="text-center">
				<p class="<?php echo esc_attr($eyebrow); ?>">Smart Choice</p>
				<h2 class="section-title">A City Where Your Investment Grows</h2>
				<p class="mt-4 text-sm sm:text-base leading-relaxed text-muted">Coimbatore is a promising destination for NRI investment, backed by strong connectivity and growth-led development.</p>
			</div>
			<ul class="mt-8 grid gap-4 sm:grid-cols-2">
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-plane" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">International Airport</span>
						<span class="block text-sm text-body mt-0.5">Easy access from overseas</span>
					</span>
				</li>
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-road" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">5 National Highways</span>
						<span class="block text-sm text-body mt-0.5">Strong regional connectivity</span>
					</span>
				</li>
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-industry" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">25,000+ Industries</span>
						<span class="block text-sm text-body mt-0.5">Established economic ecosystem</span>
					</span>
				</li>
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-gears" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">40%+ Pump Requirements</span>
						<span class="block text-sm text-body mt-0.5">Major engineering & manufacturing hub</span>
					</span>
				</li>
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-city" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">2nd Largest City</span>
						<span class="block text-sm text-body mt-0.5">Major urban centre in Tamil Nadu</span>
					</span>
				</li>
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">7+ Universities</span>
						<span class="block text-sm text-body mt-0.5">Strong education ecosystem</span>
					</span>
				</li>
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">2nd Largest IT Hub</span>
						<span class="block text-sm text-body mt-0.5">Growing technology & services sector</span>
					</span>
				</li>
				<li class="flex items-center gap-4 rounded-lg border border-[#f0e6da]/60 bg-cream px-4 py-4 sm:px-5">
					<span class="w-11 h-11 shrink-0 rounded-full bg-white text-gold inline-flex items-center justify-center"><i class="fa-solid fa-mountain-sun" aria-hidden="true"></i></span>
					<span class="self-stretch w-px bg-[#e8dccd]"></span>
					<span>
						<span class="block text-xs font-semibold uppercase tracking-wide text-gold">20 Km to Ooty</span>
						<span class="block text-sm text-body mt-0.5">Access to a major leisure destination</span>
					</span>
				</li>
			</ul>
		</div>
	</section>

	<!-- ============ SECTION 2: Find a Property That Fits Your Plans in India ============ -->
	<section id="property-options" class="pb-12 sm:pb-16">
		<div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
			<div class="text-center">
				<p class="<?php echo esc_attr($eyebrow); ?>">Property Options</p>
				<h2 class="section-title">Find a Property That Fits Your Plans in India</h2>
			</div>
			<div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
				<article class="flex flex-col rounded-lg border border-gray-200 bg-white overflow-hidden shadow-sm">
					<img src="assets/images/property/apartments.jpg" alt="Apartments" class="w-full aspect-[4/3] object-cover" loading="lazy" />
					<div class="flex flex-1 flex-col items-center text-center px-5 py-6">
						<h3 class="text-sm font-semibold uppercase tracking-wide text-navy">Apartments in Coimbatore</h3>
						<p class="mt-3 text-xs leading-5 text-muted">Apartments in Coimbatore offer NRIs a convenient option for family living or rental income. Consider location, amenities, maintenance charges, rental demand, and ownership terms before investing.</p>
						<a href="#" class="mt-auto pt-5 inline-flex items-center gap-2 text-xs font-medium text-gold-dark hover:text-[#8f6535] transition-colors">Explore more <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
					</div>
				</article>
				<article class="flex flex-col rounded-lg border border-gray-200 bg-white overflow-hidden shadow-sm">
					<img src="assets/images/property/villas.jpg" alt="Villas" class="w-full aspect-[4/3] object-cover" loading="lazy" />
					<div class="flex flex-1 flex-col items-center text-center px-5 py-6">
						<h3 class="text-sm font-semibold uppercase tracking-wide text-navy">Villas in Coimbatore</h3>
						<p class="mt-3 text-xs leading-5 text-muted">Villas in Coimbatore offer independent living, spacious layouts, and privacy for families. Evaluate location, construction quality, security, maintenance, and long-term property management.</p>
						<a href="#" class="mt-auto pt-5 inline-flex items-center gap-2 text-xs font-medium text-gold-dark hover:text-[#8f6535] transition-colors">Explore more <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
					</div>
				</article>
				<article class="flex flex-col rounded-lg border border-gray-200 bg-white overflow-hidden shadow-sm">
					<img src="assets/images/property/plots.jpg" alt="Plots" class="w-full aspect-[4/3] object-cover" loading="lazy" />
					<div class="flex flex-1 flex-col items-center text-center px-5 py-6">
						<h3 class="text-sm font-semibold uppercase tracking-wide text-navy">Residential Plots in Coimbatore</h3>
						<p class="mt-3 text-xs leading-5 text-muted">Residential plots in Coimbatore allow NRIs to own land and build a home in the future. Check land title, DTCP or RERA applicability, approvals, access, and infrastructure before purchasing.</p>
						<a href="#" class="mt-auto pt-5 inline-flex items-center gap-2 text-xs font-medium text-gold-dark hover:text-[#8f6535] transition-colors">Explore more <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
					</div>
				</article>
				<article class="flex flex-col rounded-lg border border-gray-200 bg-white overflow-hidden shadow-sm">
					<img src="assets/images/property/retirement.jpg" alt="Retirement Homes" class="w-full aspect-[4/3] object-cover" loading="lazy" />
					<div class="flex flex-1 flex-col items-center text-center px-5 py-6">
						<h3 class="text-sm font-semibold uppercase tracking-wide text-navy">Retirement Homes in Coimbatore</h3>
						<p class="mt-3 text-xs leading-5 text-muted">Retirement homes in Coimbatore offer options for NRIs planning to return to India. Consider healthcare access, nearby amenities, mobility, community facilities, and proximity to family.</p>
						<a href="#" class="mt-auto pt-5 inline-flex items-center gap-2 text-xs font-medium text-gold-dark hover:text-[#8f6535] transition-colors">Explore more <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- ============ SECTION 3: Countries Driving NRI Interest ============ -->
	<section id="nri-interest" class="bg-brand-cream py-12 sm:py-16">
		<div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
			<div class="grid gap-10 lg:grid-cols-2 lg:gap-14 items-center">

				<!-- Left: text + country pills -->
				<div>
					<p class="<?php echo esc_attr($eyebrow); ?>">NRI Interest</p>
					<h2 class="section-title">Countries Driving NRI Interest in Coimbatore</h2>
					<p class="mt-4 text-sm sm:text-base font-semibold uppercase tracking-wide text-[#131313]">Coimbatore's global NRI connect: from around the world to Coimbatore</p>
					<p class="mt-4 text-sm sm:text-base leading-relaxed text-muted">Interest from NRI buyers comes from across the Gulf, North America, Europe and Asia-Pacific, with many looking for family homes, long-term investments, or a place to return to.</p>
					<hr class="my-6 border-[#e8dccd]" />
					<ul class="flex flex-wrap gap-3">
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/ae.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />UAE
						</li>
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/us.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />USA
						</li>
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/gb.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />UK
						</li>
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/sg.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />Singapore
						</li>
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/ca.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />Canada
						</li>
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/au.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />Australia
						</li>
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/sa.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />Saudi Arabia
						</li>
						<li class="inline-flex items-center gap-2 rounded-full bg-white pl-1.5 pr-4 py-1.5 text-xs text-body shadow-sm">
							<img src="https://flagcdn.com/w40/eu.png" alt="" class="w-6 h-6 rounded-full object-cover" loading="lazy" />Europe
						</li>
					</ul>
				</div>

				<!-- Right: bar chart card -->
				<div class="rounded-2xl bg-white p-6 sm:p-8 shadow-sm">
					<h3 class="font-prata text-lg sm:text-xl text-navy">Top NRI interest in Indian Real Estate</h3>
					<p class="mt-1 text-xs text-muted">Share of overseas enquiries by country (%)</p>
					<ul class="mt-6 space-y-4">
						<li class="grid grid-cols-[1.5rem_5rem_1fr_2.5rem] sm:grid-cols-[1.5rem_6rem_1fr_3rem] items-center gap-3 text-sm">
							<span class="text-xs font-medium text-muted">US</span>
							<span class="text-navy">USA</span>
							<span class="h-1 rounded-full bg-gray-200" role="img" aria-label="USA 35 percent"><span class="block h-full rounded-full bg-[#a8651b]" style="width:35%"></span></span>
							<span class="text-right text-xs text-body">35%</span>
						</li>
						<li class="grid grid-cols-[1.5rem_5rem_1fr_2.5rem] sm:grid-cols-[1.5rem_6rem_1fr_3rem] items-center gap-3 text-sm">
							<span class="text-xs font-medium text-muted">AE</span>
							<span class="text-navy">UAE</span>
							<span class="h-1 rounded-full bg-gray-200" role="img" aria-label="UAE 34 percent"><span class="block h-full rounded-full bg-[#a8651b]" style="width:34%"></span></span>
							<span class="text-right text-xs text-body">34%</span>
						</li>
						<li class="grid grid-cols-[1.5rem_5rem_1fr_2.5rem] sm:grid-cols-[1.5rem_6rem_1fr_3rem] items-center gap-3 text-sm">
							<span class="text-xs font-medium text-muted">EU</span>
							<span class="text-navy">Europe</span>
							<span class="h-1 rounded-full bg-gray-200" role="img" aria-label="Europe 13 percent"><span class="block h-full rounded-full bg-[#a8651b]" style="width:13%"></span></span>
							<span class="text-right text-xs text-body">13%</span>
						</li>
						<li class="grid grid-cols-[1.5rem_5rem_1fr_2.5rem] sm:grid-cols-[1.5rem_6rem_1fr_3rem] items-center gap-3 text-sm">
							<span class="text-xs font-medium text-muted">GB</span>
							<span class="text-navy">UK</span>
							<span class="h-1 rounded-full bg-gray-200" role="img" aria-label="UK 12 percent"><span class="block h-full rounded-full bg-[#a8651b]" style="width:12%"></span></span>
							<span class="text-right text-xs text-body">12%</span>
						</li>
						<li class="grid grid-cols-[1.5rem_5rem_1fr_2.5rem] sm:grid-cols-[1.5rem_6rem_1fr_3rem] items-center gap-3 text-sm">
							<span class="text-xs font-medium text-muted">SG</span>
							<span class="text-navy">Singapore</span>
							<span class="h-1 rounded-full bg-gray-200" role="img" aria-label="Singapore 8 percent"><span class="block h-full rounded-full bg-[#a8651b]" style="width:8%"></span></span>
							<span class="text-right text-xs text-body">8%</span>
						</li>
						<li class="grid grid-cols-[1.5rem_5rem_1fr_2.5rem] sm:grid-cols-[1.5rem_6rem_1fr_3rem] items-center gap-3 text-sm">
							<span class="text-xs font-medium text-muted">CA</span>
							<span class="text-navy">Canada</span>
							<span class="h-1 rounded-full bg-gray-200" role="img" aria-label="Canada 6 percent"><span class="block h-full rounded-full bg-[#a8651b]" style="width:6%"></span></span>
							<span class="text-right text-xs text-body">6%</span>
						</li>
						<li class="grid grid-cols-[1.5rem_5rem_1fr_2.5rem] sm:grid-cols-[1.5rem_6rem_1fr_3rem] items-center gap-3 text-sm">
							<span class="text-xs font-medium text-muted">AU</span>
							<span class="text-navy">Australia</span>
							<span class="h-1 rounded-full bg-gray-200" role="img" aria-label="Australia 5 percent"><span class="block h-full rounded-full bg-[#a8651b]" style="width:5%"></span></span>
							<span class="text-right text-xs text-body">5%</span>
						</li>
					</ul>
				</div>

			</div>
		</div>
	</section>

	<!-- ======================= Need Guidence ======================= -->
	<section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
		<div class="container mx-auto text-center mb-6">
			<p class="section-eyebrow mb-3">Beyond Investment</p>
			<h2 class="section-title">More Than an Investment. A Connection to Home</h2>
			<p class="mt-4 text-body leading-relaxed">For many NRIs, owning property in India means more than an investment. It offers a home for family, a place to return to, and a connection to their roots. With established communities, quality education, healthcare, and growing opportunities, Coimbatore offers a welcoming place to live, invest, and build your future.</p>
		</div>
		<div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
			<div class="flex gap-8 flex-col">
				<div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
					<img src="https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-2.svg" alt="Looking for a Home?" class="w-16">

					<div class="space-y-2">
						<h3 class="font-semibold text-gold-dark text-lg">A Home for Your Family</h3>
						<p class="text-[#4D5461]">Choose a property that supports your family's needs
							today while allowing room for future changes.</p>
					</div>
				</div>

				<div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
					<img src="https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-1.svg" alt="Looking to Invest?" class="w-16">

					<div class="space-y-2">
						<h3 class="font-semibold text-gold-dark text-lg">A Place to Return To</h3>
						<p class="text-[#4D5461]">Plan ahead for a future move to India with a home
							that matches your preferred lifestyle, location, and timeline.</p>
					</div>
				</div>

				<div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
					<img src="https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-4.svg" alt="Planning for the Future?" class="w-16">

					<div class="space-y-2">
						<h3 class="font-semibold text-gold-dark text-lg">An Asset for the Long Term</h3>
						<p class="text-[#4D5461]">Evaluate property ownership as part of your wider
							financial plans, considering costs, liquidity,
							rental prospects, and market risks.</p>
					</div>
				</div>

				<a href="tel:7092958830" class="font-semibold text-white bg-gold-dark rounded-lg flex gap-4 items-center justify-center p-4 text-lg mt-8"><i class="fa-solid fa-phone mr-2"></i>Talk to our Experts For Guidance<i class="fa-solid fa-arrow-right"></i></a>
			</div>

			<!-- <div class="reveal relative"> -->
			<div class="rounded-2xl overflow-hidden h-full min-h-[26.25rem] bg-cover bg-center" style="background-image: url('https://estatepartners.in/wp-content/uploads/2026/11/NRIImages-1-scaled.jpg');">

			</div>
	</section>

	<!-- ======================= HOW WE VERIFY ======================= -->
	<section class="bg-navy <?php echo esc_attr($section); ?>">
		<div class="<?php echo esc_attr($container); ?>">
			<div class="reveal text-center text-white">
				<p class="text-gold-light font-bold uppercase tracking-[0.18em] text-sm mb-3"><?php esc_html_e('Investment Guide', $td); ?></p>
				<h2 class="font-prata text-3xl sm:text-4xl leading-tight"><?php esc_html_e('Make an Informed Property Decision from Abroad', $td); ?></h2>
				<p class="mt-3 max-w-3xl mx-auto text-sm text-white/80"><?php esc_html_e('Buying property while living overseas requires more than choosing a location and comparing prices. Understanding the financial, legal, and practical responsibilities can help you make a decision that suits your circumstances.', $td); ?></p>
			</div>
			<div class="mt-10 sm:mt-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
				<?php foreach ($verify as $item) : ?>
					<div class="reveal bg-white rounded-xl p-7 shadow-lg text-body">
						<span class="inline-flex items-center justify-center text-lg"><img src="<?php echo esc_url($item['icon']); ?>" alt="<?php echo esc_attr($item['title']); ?>" class="w-14 h-14" loading="lazy" /></span>
						<h3 class="mt-4 text-lg font-semibold text-navy"><?php echo esc_html($item['title']); ?></h3>
						<p class="mt-2 text-sm sm:text-base leading-relaxed"><?php echo esc_html($item['text']); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ======================= HOW WE VERIFY ======================= -->
	<section class="<?php echo esc_attr($section); ?>">
		<div class="<?php echo esc_attr($container); ?>">
			<div class="reveal text-center text-white">
				<p class="section-eyebrow mb-3"><?php esc_html_e('BUYING CHECKLIST', $td); ?></p>
				<h2 class="section-title">What Should You Prepare Before Buying Property in India?</h2>
				<p class="mt-4 text-body leading-relaxed">Being prepared can make your property search more efficient. Before proceeding with a purchase, understand the documentation,
financial arrangements, and legal checks relevant to your circumstances.</p>
			</div>
			<div class="mt-10 sm:mt-14 grid grid-cols-1 md:grid-cols-2 gap-6">
				<?php foreach ($checklist as $item) : ?>
					<div class="reveal bg-cream border border-[#E4CEBA] rounded-xl p-7 shadow-lg text-muted">
						<div class="flex gap-4 items-center">
							<span class="inline-flex items-center justify-center text-lg"><img src="<?php echo esc_url($item['icon']); ?>" alt="<?php echo esc_attr($item['title']); ?>" class="w-14 h-14" loading="lazy" /></span>
							<h3 class="text-lg font-semibold text-[#B3814E]"><?php echo esc_html($item['title']); ?></h3>
						</div>
						<p class="mt-2 text-sm sm:text-base leading-relaxed"><?php echo esc_html($item['text']); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php
	require get_theme_file_path('/template-parts/guide-archive.php');
	?>

	<!-- ======================= Need Guidence ======================= -->
	<section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
		<div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

			<div class="reveal relative h-full">
				<div class="reveal relative rounded-2xl overflow-hidden h-full min-h-[26.25rem] bg-cover bg-center" style="background-image: url('https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-5.png');">
					<!-- <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-5.png" alt="Property agreement signing with Estate Partners guidance" class="w-full h-full min-h-[26.25rem] object-cover" loading="lazy" /> -->
				</div>
			</div>

			<div class="grid lg:grid-cols-3 bg-cream p-6 sm:p-12 rounded-3xl border border-[#B3814E80] gap-6">
				<h2 class="text-gold font-prata text-xl lg:text-2xl font-semibold text-center col-span-2 md:col-span-3">Explore Coimbatore from
					wherever you are
				</h2>

				<div class="col-span-3">
					<?php echo do_shortcode('[wpforms id="41"]'); ?>
				</div>
				<div class="col-span-3 grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-2 2xl:grid-cols-3 gap-4 text-base">
					<a href="#site-visit" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
						<i class="fa-solid fa-phone text-xl xl:text-2xl text-navy border p-3 rounded-full"></i>
						Get Free Consultation
					</a>
					<a href="http://estatepartners.in/wp-content/uploads/2026/11/Infinium-Central-16-EP.pdf" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
						<i class="fa-brands fa-whatsapp text-xl xl:text-2xl text-navy border p-3 rounded-full"></i>
						WhatsApp
					</a>
					<a href="https://wa.me/917092958830" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
						<i class="fa-regular fa-calendar-check text-xl xl:text-2xl text-navy border p-3 rounded-full"></i>
						Book Site Visit
					</a>
				</div>

			</div>

		</div>
	</section>

	<?php get_template_part('template-parts/property-landing-old/faq'); ?>

	<!-- ======================= FAQ ======================= -->
	<section class="bg-brand-cream py-16 sm:py-20">
		<div class="<?php echo esc_attr($container); ?>">
			<h2 class="reveal section-title text-center"><?php esc_html_e('Frequently Asked Questions About Buying Property in India as an NRI', $td); ?></h2>

			<div class="reveal mt-10 max-w-3xl mx-auto">
				<?php foreach ($faqs as $i => $faq) : ?>
					<details name="emi-faq" class="border-b border-[#d9cdbd]" <?php echo 0 === $i ? 'open' : ''; ?>>
						<summary class="flex items-center justify-between gap-6 cursor-pointer list-none py-5 text-navy font-medium [&::-webkit-details-marker]:hidden">
							<span><?php echo esc_html(($i + 1) . '. ' . $faq['q']); ?></span>
							<span class="shrink-0 text-gold">
								<span class="faq-plus"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
								<span class="faq-minus"><i class="fa-solid fa-minus" aria-hidden="true"></i></span>
							</span>
						</summary>
						<p class="pb-5 pr-10 pl-5 text-sm leading-relaxed text-body"><?php echo esc_html($faq['a']); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
