<?php

/**
 * Template Name: Privacy Policy
 *
 * Legal page: hero, sticky table of contents and numbered sections.
 * Edit the copy in $intro and $sections below; the layout lives in
 * template-parts/legal-page.php. Web links open in a new tab.
 *
 * @package EstatePartners
 */

get_header();

$intro = <<<'HTML'
	<p>At Estate Partners, we respect your privacy and are committed to protecting the personal information you share with us.</p>
	<p>Estate Partners helps individuals discover, compare and explore residential properties across Coimbatore, including apartments, villas and residential plots. To provide relevant property information, personalised assistance and enquiry support, we may collect and process certain personal information through our website and communication channels.</p>
	<p>This Privacy Policy explains what information we collect, how we use it, when we may share it and the choices available to you regarding your personal information.</p>
	<p>By accessing our website (<a href="https://estatepartners.in/" target="_blank" rel="noopener noreferrer">https://estatepartners.in/</a>) or submitting information through our enquiry forms, you acknowledge that you have read this Privacy Policy.</p>
	HTML;

$sections = array(
	array(
		'id'    => 'information-we-collect',
		'title' => 'Information We Collect',
		'html'  => <<<'HTML'
		<p>We may collect the following categories of information when you visit our website, submit an enquiry or communicate with our team.</p>
		<h3>1.1 Personal Information</h3>
		<p>Information that you voluntarily provide through our website forms, phone calls, WhatsApp or other communication channels, including:</p>
		<ul>
			<li>Full name.</li>
			<li>Mobile number.</li>
			<li>Email address.</li>
			<li>Contact details.</li>
			<li>Other information you choose to provide.</li>
		</ul>
		<h3>1.2 Property Preferences and Requirements</h3>
		<p>To help you identify suitable properties, we may collect information such as:</p>
		<ul>
			<li>Preferred property type (apartments, villas or residential plots).</li>
			<li>Preferred locations in Coimbatore.</li>
			<li>Budget and investment range.</li>
			<li>Preferred property configuration.</li>
			<li>Purpose of purchase (residential use or investment).</li>
			<li>Site visit preferences.</li>
			<li>Other property-related requirements.</li>
		</ul>
		<h3>1.3 Website and Technical Information</h3>
		<p>When you visit our website, certain technical information may be collected automatically, including:</p>
		<ul>
			<li>IP address.</li>
			<li>Browser type and version.</li>
			<li>Device type and operating system.</li>
			<li>Website pages visited.</li>
			<li>Date and time of website visits.</li>
			<li>Traffic sources and referral information.</li>
			<li>Website interactions and usage patterns.</li>
		</ul>
		<p>This information may be collected through cookies, analytics tools and similar technologies.</p>
		<h3>1.4 Communication Information</h3>
		<p>We may maintain records of enquiries, calls, emails, WhatsApp communications, site visit requests and other interactions with our team to respond to your requirements and provide customer support.</p>
		<p>We do not intentionally request sensitive personal information through our standard property enquiry forms.</p>
		HTML,
	),
	array(
		'id'    => 'how-we-use-your-information',
		'title' => 'How We Use Your Information',
		'html'  => <<<'HTML'
		<p>Estate Partners uses the information collected for legitimate business and customer service purposes, including:</p>
		<ul>
			<li>Responding to property enquiries and requests.</li>
			<li>Understanding your property requirements and preferences.</li>
			<li>Suggesting relevant apartments, villas and residential plots.</li>
			<li>Sharing project details, pricing information and availability updates.</li>
			<li>Coordinating property site visits.</li>
			<li>Providing property discovery and buyer assistance services.</li>
			<li>Connecting you with relevant developers or authorised project representatives when required to fulfil your enquiry.</li>
			<li>Improving our website, services and customer experience.</li>
			<li>Analysing website traffic and visitor behaviour.</li>
			<li>Sending relevant property updates, new project announcements and promotional offers where permitted.</li>
			<li>Maintaining business records and fulfilling applicable legal and regulatory obligations.</li>
		</ul>
		<p>We will use personal information for the purposes explained in this Privacy Policy and other purposes permitted by applicable law.</p>
		HTML,
	),
	array(
		'id'    => 'how-we-share-your-information',
		'title' => 'How We Share Your Information',
		'html'  => <<<'HTML'
		<p>Estate Partners respects the privacy of its users. We do not sell or rent personal information to third parties for their independent commercial use.</p>
		<p>However, we may share relevant information in the following circumstances:</p>
		<h3>3.1 With Property Developers and Project Representatives</h3>
		<p>When you enquire about a specific property or request a site visit, we may share relevant contact details and property requirements with the respective developer, builder, promoter or authorised sales representative to facilitate your enquiry.</p>
		<h3>3.2 With Service Providers</h3>
		<p>We may use trusted third-party service providers to support our business operations, including:</p>
		<ul>
			<li>Website hosting and maintenance providers.</li>
			<li>CRM and customer enquiry management platforms.</li>
			<li>Email and communication service providers.</li>
			<li>Website analytics providers.</li>
			<li>Marketing and advertising technology providers.</li>
			<li>IT support and technical service providers.</li>
		</ul>
		<p>These providers may process relevant information on our behalf to deliver their services.</p>
		<h3>3.3 For Legal and Regulatory Requirements</h3>
		<p>We may disclose information where required by applicable laws, regulations, court orders, government authorities or other lawful requests.</p>
		<h3>3.4 Business Transfers</h3>
		<p>If Estate Partners undergoes a business restructuring, merger, acquisition or transfer of business operations, relevant information may be transferred as part of that process, subject to applicable legal requirements and appropriate safeguards.</p>
		HTML,
	),
	array(
		'id'    => 'cookies-and-website-analytics',
		'title' => 'Cookies and Website Analytics',
		'html'  => <<<'HTML'
		<p>Our website may use cookies and similar technologies to improve website functionality, understand visitor behaviour and enhance the browsing experience.</p>
		<p>Cookies may help us:</p>
		<ul>
			<li>Remember website preferences.</li>
			<li>Understand how visitors navigate our website.</li>
			<li>Measure website traffic and performance.</li>
			<li>Identify popular property pages and content.</li>
			<li>Improve website functionality and user experience.</li>
			<li>Measure the effectiveness of marketing campaigns.</li>
		</ul>
		<p>We may use third-party analytics and advertising tools, such as Google Analytics and other relevant services, depending on the technologies implemented on our website.</p>
		<p>You can manage or disable cookies through your browser settings. Please note that disabling certain cookies may affect some website functionalities.</p>
		<p>Where required by applicable law, we will obtain the necessary consent before using non-essential cookies or similar tracking technologies.</p>
		HTML,
	),
	array(
		'id'    => 'data-security',
		'title' => 'Data Security',
		'html'  => <<<'HTML'
		<p>We take reasonable technical and organisational measures to protect the personal information entrusted to us against unauthorised access, alteration, disclosure, loss or misuse.</p>
		<p>Depending on the nature of the information and the services used, these measures may include:</p>
		<ul>
			<li>Restricted access to personal information.</li>
			<li>Secure website and hosting configurations.</li>
			<li>Appropriate access controls.</li>
			<li>Use of trusted technology and service providers.</li>
			<li>Reasonable security practices for handling customer enquiries.</li>
		</ul>
		<p>While we make reasonable efforts to protect your information, no method of internet transmission or electronic storage can be guaranteed to be completely secure.</p>
		HTML,
	),
	array(
		'id'    => 'data-retention',
		'title' => 'Data Retention',
		'html'  => <<<'HTML'
		<p>We retain personal information only for as long as reasonably necessary to fulfil the purposes for which it was collected, including responding to enquiries, providing customer assistance, maintaining business records and meeting applicable legal requirements.</p>
		<p>Information may be retained for a longer period where required for legal, regulatory, contractual or dispute-resolution purposes.</p>
		<p>When personal information is no longer required, we will take reasonable steps to delete, anonymise or securely dispose of it, subject to applicable legal requirements.</p>
		HTML,
	),
	array(
		'id'    => 'your-privacy-rights-and-choices',
		'title' => 'Your Privacy Rights and Choices',
		'html'  => <<<'HTML'
		<p>Subject to applicable laws, you may have the right to:</p>
		<ul>
			<li>Request information about the personal data we hold about you.</li>
			<li>Request correction of inaccurate or incomplete personal information.</li>
			<li>Request deletion of personal information where legally permissible.</li>
			<li>Withdraw consent for the processing of personal information where processing is based on consent.</li>
			<li>Opt out of promotional emails, calls or messages.</li>
			<li>Raise concerns regarding the use or handling of your personal information.</li>
		</ul>
		<p>If you no longer wish to receive promotional communications from Estate Partners, you can contact us using the details provided below.</p>
		<p>Withdrawing consent will not affect processing that was lawfully carried out before the withdrawal. We may also retain certain information where required by law or necessary to fulfil existing contractual or legal obligations.</p>
		HTML,
	),
	array(
		'id'    => 'third-party-websites-and-services',
		'title' => 'Third-Party Websites and Services',
		'html'  => <<<'HTML'
		<p>Our website may contain links to third-party websites and platforms, including:</p>
		<ul>
			<li>Property developer websites.</li>
			<li>Project websites.</li>
			<li>Google Maps and other mapping services.</li>
			<li>Social media platforms.</li>
			<li>WhatsApp and other communication services.</li>
		</ul>
		<p>When you access these external websites or services, their respective privacy policies and terms will apply.</p>
		<p>Estate Partners does not control the privacy practices or data handling procedures of third-party websites. We encourage you to review their privacy policies before sharing your personal information.</p>
		HTML,
	),
	array(
		'id'    => 'marketing-communications',
		'title' => 'Marketing Communications',
		'html'  => <<<'HTML'
		<p>If you submit an enquiry or express interest in our services, we may contact you to respond to your request and share relevant property information.</p>
		<p>We may also send updates regarding:</p>
		<ul>
			<li>New residential projects.</li>
			<li>Property launches.</li>
			<li>Relevant price and availability updates.</li>
			<li>Property-related information and offers.</li>
			<li>Other services offered by Estate Partners.</li>
		</ul>
		<p>Promotional communications will be sent subject to applicable consent and communication requirements.</p>
		<p>You may opt out of promotional communications at any time by contacting us or using the unsubscribe facility where available.</p>
		<p>Opting out of marketing communications will not prevent us from sending essential messages relating to an existing enquiry or service request.</p>
		HTML,
	),
	array(
		'id'    => 'children-s-privacy',
		'title' => 'Children\'s Privacy',
		'html'  => <<<'HTML'
		<p>Our website and property discovery services are intended for individuals who are legally capable of making property-related enquiries and decisions.</p>
		<p>We do not knowingly collect personal information directly from children through our standard website enquiry forms.</p>
		<p>If we become aware that personal information has been collected from a child without the necessary legally required authorisation, we will take appropriate steps in accordance with applicable law.</p>
		HTML,
	),
	array(
		'id'    => 'changes-to-this-privacy-policy',
		'title' => 'Changes to This Privacy Policy',
		'html'  => <<<'HTML'
		<p>Estate Partners may update this Privacy Policy from time to time to reflect changes in our business operations, website functionality, technology, data handling practices or applicable legal requirements.</p>
		<p>Any changes will be published on this page with an updated revision date.</p>
		<p>We encourage visitors to review this page periodically to stay informed about how their personal information is handled.</p>
		HTML,
	),
	array(
		'id'    => 'contact-us-and-privacy-queries',
		'title' => 'Contact Us and Privacy Queries',
		'html'  => <<<'HTML'
		<p>If you have any questions, concerns or requests relating to this Privacy Policy or the handling of your personal information, you can contact us using the details below.</p>
		<div class="legal-contact">
			<p class="legal-contact-name">Estate Partners</p>
			<ul>
				<li><i class="fa-solid fa-globe" aria-hidden="true"></i><span><span class="legal-contact-label">Website</span><a href="https://estatepartners.in/" target="_blank" rel="noopener noreferrer">https://estatepartners.in/</a></span></li>
				<li><i class="fa-solid fa-phone" aria-hidden="true"></i><span><span class="legal-contact-label">Phone</span><a href="tel:+917092958830">+91 70929 58830</a></span></li>
				<li><i class="fa-solid fa-envelope" aria-hidden="true"></i><span><span class="legal-contact-label">Email</span><a href="mailto:info@estatepartners.in">info@estatepartners.in</a></span></li>
				<li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span><span class="legal-contact-label">Address</span>Tidel Park, Villankurichi Rd, B.R. Puram Industrial Estate, Coimbatore, Tamil Nadu 641014</span></li>
			</ul>
		</div>
		<p>For privacy-related requests, please mention "Privacy Policy Request" in the subject line of your email so that our team can identify and respond to your request appropriately.</p>
		HTML,
	),
);

get_template_part(
	'template-parts/legal-page',
	null,
	array(
		'eyebrow'  => 'Legal',
		'title'    => 'Privacy Policy',
		'updated'  => '10 November 2026',
		'intro'    => $intro,
		'sections' => $sections,
	)
);

get_footer();
