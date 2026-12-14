<?php

/**
 * Template Name: Terms and Conditions
 *
 * Legal page: hero, sticky table of contents and numbered sections.
 * Edit the copy in $intro and $sections below; the layout lives in
 * template-parts/legal-page.php. Web links open in a new tab.
 *
 * @package EstatePartners
 */

get_header();

$intro = <<<'HTML'
	<p>Welcome to Estate Partners. These Terms and Conditions govern your access to and use of the Estate Partners website (<a href="https://estatepartners.in/" target="_blank" rel="noopener noreferrer">https://estatepartners.in/</a>) and the information, property discovery services and assistance offered through our platform.</p>
	<p>Estate Partners helps individuals explore, compare and identify residential property opportunities across Coimbatore, including apartments, villas and residential plots.</p>
	<p>By accessing or using this website, submitting an enquiry, requesting property information or using any of our services, you acknowledge that you have read and agreed to these Terms and Conditions. If you do not agree with these Terms, please discontinue using the website.</p>
	HTML;

$sections = array(
	array(
		'id'    => 'about-estate-partners',
		'title' => 'About Estate Partners',
		'html'  => <<<'HTML'
		<p>Estate Partners is a real estate property discovery and advisory platform focused on helping buyers find suitable residential properties in Coimbatore.</p>
		<p>Our services include:</p>
		<ul>
			<li>Providing information about residential apartments, villas and plots.</li>
			<li>Helping users discover and compare properties across different locations.</li>
			<li>Sharing project details, pricing information, amenities, floor plans and location insights.</li>
			<li>Assisting customers in shortlisting properties based on their requirements and budget.</li>
			<li>Coordinating property enquiries and site visits.</li>
			<li>Providing guidance and assistance throughout the property discovery and buying process.</li>
		</ul>
		<p>Estate Partners acts as a property discovery and buyer assistance platform. Property development, construction, ownership, sale agreements, booking terms and delivery obligations remain the responsibility of the respective developers, promoters or property owners.</p>
		HTML,
	),
	array(
		'id'    => 'website-purpose-and-disclaimer',
		'title' => 'Website Purpose and Disclaimer',
		'html'  => <<<'HTML'
		<p>The Estate Partners website is intended for informational, promotional and property discovery purposes.</p>
		<p>We make reasonable efforts to provide accurate and updated information. However, the information displayed on the website should not be considered a final offer, contractual commitment or guarantee of property availability.</p>
		<p>Users are advised to verify all important property details directly with the respective developer, promoter or authorised representative before making a purchase decision.</p>
		<p>Estate Partners shall not be responsible for decisions made solely based on information published on this website without independent verification.</p>
		HTML,
	),
	array(
		'id'    => 'property-information-and-listings',
		'title' => 'Property Information and Listings',
		'html'  => <<<'HTML'
		<p>Estate Partners may display information about residential projects and properties developed, marketed or offered by third-party developers, builders, promoters and property owners.</p>
		<p>The information may include:</p>
		<ul>
			<li>Project names and descriptions.</li>
			<li>Property types and configurations.</li>
			<li>Indicative prices and payment details.</li>
			<li>Project locations and nearby landmarks.</li>
			<li>Amenities and facilities.</li>
			<li>Floor plans, layouts and specifications.</li>
			<li>Project approvals and registration details.</li>
			<li>Construction status and expected possession timelines.</li>
			<li>Unit availability and booking information.</li>
		</ul>
		<p>Although we endeavour to maintain accurate information, property details may change from time to time without prior notice.</p>
		<p>Prices, availability, specifications, offers, amenities, layouts and possession schedules are subject to confirmation by the respective developer or authorised seller.</p>
		<p>Photographs, illustrations, sample interiors, architectural images and visual representations are provided for general reference. Actual construction, finishes, furnishings, landscaping and specifications may differ.</p>
		HTML,
	),
	array(
		'id'    => 'property-verification-and-due-diligence',
		'title' => 'Property Verification and Due Diligence',
		'html'  => <<<'HTML'
		<p>Estate Partners encourages every prospective buyer to independently verify the legal, financial and technical aspects of a property before proceeding with a purchase.</p>
		<p>This includes, where applicable:</p>
		<ul>
			<li>Ownership and title documents.</li>
			<li>Land records and encumbrance details.</li>
			<li>DTCP, CMDA or other applicable planning approvals.</li>
			<li>RERA registration and project details.</li>
			<li>Building permissions and completion certificates.</li>
			<li>Sale agreements and payment schedules.</li>
			<li>Applicable taxes, registration charges and additional costs.</li>
		</ul>
		<p>Information displayed as verified on the website indicates that certain project information has been reviewed or checked by Estate Partners based on available sources. It should not be interpreted as a guarantee of title, legal clearance, construction quality or regulatory compliance.</p>
		<p>Estate Partners does not replace independent legal, financial or technical professionals.</p>
		HTML,
	),
	array(
		'id'    => 'enquiries-site-visits-and-customer-assistance',
		'title' => 'Enquiries, Site Visits and Customer Assistance',
		'html'  => <<<'HTML'
		<p>Users may submit enquiries through website forms, phone calls, WhatsApp or other communication channels provided on the website.</p>
		<p>By submitting an enquiry, you agree that Estate Partners and its authorised representatives may contact you to:</p>
		<ul>
			<li>Respond to your property-related enquiries.</li>
			<li>Understand your property requirements.</li>
			<li>Share relevant project information and updates.</li>
			<li>Arrange or coordinate property site visits.</li>
			<li>Assist you in comparing suitable properties.</li>
			<li>Provide relevant information regarding the buying process.</li>
		</ul>
		<p>Submitting an enquiry does not constitute a property booking, purchase agreement or confirmation of unit availability.</p>
		<p>Site visits are subject to availability and confirmation from the respective project developer or authorised representative.</p>
		HTML,
	),
	array(
		'id'    => 'zero-brokerage-policy',
		'title' => 'Zero Brokerage Policy',
		'html'  => <<<'HTML'
		<p>Estate Partners aims to help property buyers discover and purchase suitable residential properties without charging them brokerage for its standard buyer assistance services.</p>
		<p>Our Zero Brokerage offering means that Estate Partners does not charge buyers a brokerage fee for its standard property discovery and buyer assistance services.</p>
		<p>However, this does not mean that all property-related expenses are waived. Buyers remain responsible for applicable statutory charges, registration fees, taxes, maintenance deposits, developer charges and other amounts payable under the respective property transaction.</p>
		<p>Any additional services or separately agreed charges, if applicable, will be communicated to the customer before proceeding.</p>
		HTML,
	),
	array(
		'id'    => 'pricing-and-price-match-information',
		'title' => 'Pricing and Price Match Information',
		'html'  => <<<'HTML'
		<p>Prices displayed on Estate Partners may be indicative and are subject to confirmation by the respective developer or authorised seller.</p>
		<p>Our website may communicate price-related offers, including a price-match commitment where a lower price is identified for the same property.</p>
		<p>Any such price-match request will be subject to verification and comparison of the same project, unit, configuration, specifications, payment terms, applicable offers and other relevant commercial conditions.</p>
		<p>The comparison must be based on a genuine and verifiable offer from an authorised source.</p>
		<p>Final pricing, discounts and offers remain subject to confirmation and approval by the respective developer or seller.</p>
		HTML,
	),
	array(
		'id'    => 'bookings-payments-and-refunds',
		'title' => 'Bookings, Payments and Refunds',
		'html'  => <<<'HTML'
		<p>Estate Partners does not independently guarantee or confirm property bookings unless specifically authorised to act in that capacity.</p>
		<p>All property bookings, advances, instalments and other payments must be made through payment channels officially authorised by the respective developer, promoter or seller.</p>
		<p>Users are advised to:</p>
		<ul>
			<li>Verify the beneficiary and payment instructions before transferring funds.</li>
			<li>Obtain official receipts for all payments.</li>
			<li>Review the booking form and sale agreement carefully.</li>
			<li>Understand the applicable cancellation and refund conditions.</li>
		</ul>
		<p>Booking confirmation, cancellation, refund eligibility and payment schedules are governed by the terms and conditions of the respective developer or seller.</p>
		<p>Estate Partners is not responsible for payment disputes, booking cancellations or refund delays arising from the actions or policies of third-party developers or sellers.</p>
		HTML,
	),
	array(
		'id'    => 'third-party-developers-and-service-providers',
		'title' => 'Third-Party Developers and Service Providers',
		'html'  => <<<'HTML'
		<p>Estate Partners may work with or share relevant property enquiries with developers, builders, promoters, property owners, authorised sales representatives and other service providers to facilitate customer enquiries and property transactions.</p>
		<p>Estate Partners does not own or develop every property displayed on its website.</p>
		<p>Any construction, delivery, quality, possession, warranty, maintenance or contractual commitments relating to a property remain the responsibility of the respective developer or seller, subject to the applicable agreement and law.</p>
		HTML,
	),
	array(
		'id'    => 'intellectual-property-rights',
		'title' => 'Intellectual Property Rights',
		'html'  => <<<'HTML'
		<p>All website content, including text, descriptions, graphics, logos, photographs, designs, illustrations, page layouts and other materials, is protected by applicable intellectual property laws.</p>
		<p>Unless otherwise stated, the content created specifically for Estate Partners belongs to Estate Partners or its respective licensors.</p>
		<p>Project photographs, logos, brochures, floor plans and other third-party materials remain the property of their respective owners or authorised licensors.</p>
		<p>Users may not copy, reproduce, republish, distribute, modify or commercially exploit website content without obtaining the necessary prior written permission from the relevant rights holder.</p>
		HTML,
	),
	array(
		'id'    => 'user-responsibilities',
		'title' => 'User Responsibilities',
		'html'  => <<<'HTML'
		<p>By using this website, you agree:</p>
		<ul>
			<li>To provide accurate and genuine information when submitting enquiries.</li>
			<li>Not to misuse website forms, contact details or communication channels.</li>
			<li>Not to submit false, misleading or fraudulent enquiries.</li>
			<li>Not to attempt unauthorised access to the website or its systems.</li>
			<li>Not to upload or transmit harmful software or malicious content.</li>
			<li>Not to reproduce or misuse website content or intellectual property.</li>
			<li>To use the website only for lawful purposes.</li>
		</ul>
		<p>Estate Partners reserves the right to restrict access or take appropriate action in cases of misuse or fraudulent activity.</p>
		HTML,
	),
	array(
		'id'    => 'third-party-links',
		'title' => 'Third-Party Links',
		'html'  => <<<'HTML'
		<p>Our website may contain links to external websites, including developer websites, property project websites, maps, social media platforms and other third-party services.</p>
		<p>These links are provided for convenience and reference.</p>
		<p>Estate Partners does not control the content, availability, privacy policies or practices of third-party websites. Users accessing external websites do so at their own discretion and risk.</p>
		<p>We recommend reviewing the terms and privacy policies of those websites before sharing personal information or engaging in transactions.</p>
		HTML,
	),
	array(
		'id'    => 'limitation-of-liability',
		'title' => 'Limitation of Liability',
		'html'  => <<<'HTML'
		<p>To the extent permitted under applicable law, Estate Partners shall not be liable for:</p>
		<ul>
			<li>Errors, omissions or inaccuracies in third-party property information.</li>
			<li>Changes in property prices, availability, specifications or offers.</li>
			<li>Actions, omissions or representations made by developers, promoters or property owners.</li>
			<li>Construction delays, possession delays or project-related disputes.</li>
			<li>Financial or investment decisions made by users.</li>
			<li>Temporary website interruptions, technical issues or service unavailability.</li>
			<li>Losses arising from the use of third-party websites or services.</li>
		</ul>
		<p>Nothing in these Terms excludes or limits any liability that cannot legally be excluded or limited under applicable law.</p>
		HTML,
	),
	array(
		'id'    => 'indemnification',
		'title' => 'Indemnification',
		'html'  => <<<'HTML'
		<p>Users agree to indemnify and hold Estate Partners, its owners, employees, representatives and authorised service providers harmless from claims, liabilities, damages, losses and expenses arising from:</p>
		<ul>
			<li>Misuse of the website.</li>
			<li>Violation of these Terms and Conditions.</li>
			<li>Submission of false or misleading information.</li>
			<li>Infringement of third-party rights.</li>
			<li>Unlawful activities carried out through the website.</li>
		</ul>
		<p>This provision shall apply to the extent permitted by applicable law.</p>
		HTML,
	),
	array(
		'id'    => 'website-availability-and-modifications',
		'title' => 'Website Availability and Modifications',
		'html'  => <<<'HTML'
		<p>Estate Partners reserves the right to modify, update, suspend or discontinue any part of the website or its services without prior notice.</p>
		<p>We do not guarantee uninterrupted or error-free website availability.</p>
		<p>We may also update property listings, website features, content and service information from time to time.</p>
		HTML,
	),
	array(
		'id'    => 'privacy-and-personal-information',
		'title' => 'Privacy and Personal Information',
		'html'  => <<<'HTML'
		<p>The collection, use, storage and sharing of personal information through this website are governed by our <a href="{{privacy_url}}" target="_blank" rel="noopener noreferrer">Privacy Policy</a>.</p>
		<p>By using the website and submitting personal information, you acknowledge that your information will be handled in accordance with the applicable Privacy Policy and laws.</p>
		<p>Please read our <a href="{{privacy_url}}" target="_blank" rel="noopener noreferrer">Privacy Policy</a> for further information.</p>
		HTML,
	),
	array(
		'id'    => 'governing-law-and-jurisdiction',
		'title' => 'Governing Law and Jurisdiction',
		'html'  => <<<'HTML'
		<p>These Terms and Conditions shall be governed by and interpreted in accordance with the laws of India.</p>
		<p>Subject to applicable law, courts having competent jurisdiction in Coimbatore, Tamil Nadu, shall have jurisdiction over disputes arising from the use of this website.</p>
		HTML,
	),
	array(
		'id'    => 'changes-to-these-terms',
		'title' => 'Changes to These Terms',
		'html'  => <<<'HTML'
		<p>Estate Partners reserves the right to revise or update these Terms and Conditions whenever necessary.</p>
		<p>Any changes will be published on this page along with the updated revision date.</p>
		<p>Users are encouraged to review this page periodically. Continued use of the website after changes are published will be subject to the revised Terms.</p>
		HTML,
	),
	array(
		'id'    => 'contact-information',
		'title' => 'Contact Information',
		'html'  => <<<'HTML'
		<p>For questions, concerns or clarifications regarding these Terms and Conditions, please contact us:</p>
		<div class="legal-contact">
			<p class="legal-contact-name">Estate Partners</p>
			<ul>
				<li><i class="fa-solid fa-globe" aria-hidden="true"></i><span><span class="legal-contact-label">Website</span><a href="https://estatepartners.in/" target="_blank" rel="noopener noreferrer">https://estatepartners.in/</a></span></li>
				<li><i class="fa-solid fa-phone" aria-hidden="true"></i><span><span class="legal-contact-label">Phone</span><a href="tel:+917092958830">+91 70929 58830</a></span></li>
				<li><i class="fa-solid fa-envelope" aria-hidden="true"></i><span><span class="legal-contact-label">Email</span><a href="mailto:info@estatepartners.in">info@estatepartners.in</a></span></li>
				<li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span><span class="legal-contact-label">Address</span>Tidel Park, Villankurichi Rd, B.R. Puram Industrial Estate, Coimbatore, Tamil Nadu 641014</span></li>
			</ul>
		</div>
		HTML,
	),
);

get_template_part(
	'template-parts/legal-page',
	null,
	array(
		'eyebrow'  => 'Legal',
		'title'    => 'Terms and Conditions',
		'updated'  => '10 November 2026',
		'intro'    => $intro,
		'sections' => $sections,
	)
);

get_footer();
