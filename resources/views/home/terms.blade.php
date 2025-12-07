@extends('home.layouts.content')
@section("title","Create a Free Profile and Let Opportunities Find You")
@section("description", "Let employers find you easily and take your career to new heights. Sign up now and get discovered")
@section("canonical", "https://www.artisanoga.com/register/artisan")
@section('keywords', "")
@section('content')

    <style>
        ol.custom-counter {
            counter-reset: section;
            list-style: none;
            padding-left: 1em;
        }

        ol.custom-counter > li {
            counter-increment: section;
            margin-bottom: 0.5em;
        }
        ol > li{
            margin-bottom: 1rem;
        }

        ol.custom-counter li ol > li::before {
            content: counter(subsection, lower-alpha) ". ";
        }

        ol.custom-counter li ol {
            counter-reset: subsection;
            list-style: none;
            padding-left: 2em;
        }

        ol.custom-counter li ol > li {
            counter-increment: subsection;
        }

        ol.custom-counter li ol > li::before {
            content: counter(section) "." counter(subsection) " ";
            font-weight: normal;
        }
        .post-a-new-job-box{
            padding: 2rem 4rem;
        }
    </style>
    <!-- End Breadcrumb Area -->

    <!-- Start Post a New Job Area -->
    <div class="col-12 offset-md-2 col-md-4 offset-lg-2 col-lg-8 mt-4">
    <h2>TERMS & CONDITIONS</h2>
    <p><i>This Terms of Service was last updated on May 1, 2023.</i></p>

    <blockquote class="blockquote">
        <p>This website and the services provided by ArtisanOga (referred to as "ArtisanOga," "we," or "our") are subject to the following terms, conditions, and notices (referred to as "Terms and Conditions"). By using this website or accessing our services, you agree to comply with these Terms and Conditions.</p>
    </blockquote>

    <div class="col-xs-12 col-md-12">
        <p><strong><u>1. User Eligibility</u></strong></p>
        <p>By using our services, you acknowledge and agree that the services are available only to individuals aged 18 years and older. You represent and warrant that you are 18 years of age or older.</p>

        <p><strong><u>2. ArtisanOga’s Role</u></strong></p>
        <p>ArtisanOga operates as a neutral facilitator, connecting users ("Users") with service providers ("Job Seekers") to fulfill their needs. While we strive to maintain a reliable platform and ensure a positive experience, it is important to note that ArtisanOga's role is limited to facilitating connections and does not extend to guaranteeing the quality, reliability, or legality of the services provided by the Job Seekers.

ArtisanOga implements screening processes and gathers feedback from Users to maintain a level of trust and safety. However, Users are responsible for conducting their own due diligence, research, and assessment of Job Seekers before entering into any agreements or transactions. It is recommended that Users thoroughly review the profiles, qualifications, references, and any other relevant information provided by Job Seekers.

While we aim to provide a secure environment, ArtisanOga cannot assume full responsibility for the actions or performance of Job Seekers. In the event of any issues or disputes, we encourage Users to communicate openly, set clear expectations, and address concerns directly with the Job Seekers.

However, ArtisanOga acknowledges its responsibility as a platform and will make reasonable efforts to investigate and address any complaints or issues raised by Users. We are committed to promoting a positive and trustworthy environment and will take appropriate action, such as removing Job Seekers who consistently fail to meet the expected standards of service.

It is important for Users to understand that engaging the services of Job Seekers carries inherent risks, and they should exercise caution, use good judgment, and seek legal advice if necessary to protect their interests. While ArtisanOga endeavors to connect Users with reliable Job Seekers, we cannot guarantee the outcome of any services rendered.

By using ArtisanOga's platform, Users acknowledge that they assume a certain level of risk and accept that ArtisanOga's liability is limited to its role as a facilitator. Users are encouraged to provide feedback, report any issues promptly, and work towards a resolution in collaboration with ArtisanOga.</p>

        <p><strong><u>3. Feedback Feature</u></strong></p>
        <p>ArtisanOga values the feedback of Users and provides a user feedback system to enhance transparency and accountability. Through this system, Users are encouraged to share their experiences, post job listings, provide comments, compliments, criticisms, and other relevant observations regarding Job Seekers.

We believe in fostering an environment of honesty, fairness, and reasonableness. Therefore, when submitting feedback, we kindly request that Users ensure their comments are honest, fair, reasonable, and substantiated. Your feedback is valuable in helping us maintain the quality and reliability of our platform.

It is important to note that any feedback or material submitted by Users to ArtisanOga's website for inclusion in the feedback system will be treated as non-confidential and non-proprietary. By submitting feedback, you acknowledge and agree that ArtisanOga may use such material without restriction.

To maintain a respectful and professional community, Users are prohibited from posting offensive, defamatory, obscene, unlawful, or objectionable material on the website. This includes material that is harmful, threatening, abusive, harassing, or otherwise reasonably objectionable.

ArtisanOga reserves the right to review and moderate the user feedback system to ensure compliance with our community guidelines. We may remove any material that violates these guidelines without prior notice. Our aim is to create a safe and positive environment for all Users.

We appreciate your cooperation in adhering to these guidelines and contributing to a constructive feedback system. Your valuable input plays a crucial role in enhancing the overall experience for all Users on ArtisanOga's platform.</p>

        <p><strong><u>4. User Warranties</u></strong></p>
        <p>By using our website and services, you agree to:</p>
        <ul>
            <li>Use the website for lawful purposes and not encourage any criminal activities;</li>
            <li>Not use any feature of the website to send unsolicited commercial emails;</li>
            <li>Not copy, reproduce, modify, or adapt any content on the website without ArtisanOga's prior written consent;</li>
            <li>Not engage in any business or enterprise that competes with ArtisanOga;</li>
            <li>Not post or propagate any material containing malicious programs;</li>
            <li>Not disrupt the flow of dialogue or negatively affect other users;</li>
            <li>Not impersonate any other person when posting material;</li>
            <li>Provide accurate contact details when using the system;</li>
        </ul>

        <p><strong><u>5. ArtisanOga’s Reservation of Rights</u></strong></p>
        <p>ArtisanOga reserves the right to remove or refuse to post any information or materials that violate applicable laws or our Terms and Conditions. We may also modify or discontinue any services without notice or liability.</p>

        <p><strong><u>6. Intellectual Property</u></strong></p>
        <p>All intellectual property rights on this website, including software, trademarks, logos, and other materials, belong to ArtisanOga or its licensors. You agree not to acquire any rights or interest in ArtisanOga's intellectual property. By submitting any information or material to ArtisanOga, you grant us a license to use it for the purpose it was provided.</p>

        <p><strong><u>7. Disclaimer and Acknowledgments</u></strong></p>
        <p>At ArtisanOga, we take pride in our meticulous curation, screening, and recommendation process for Job Seekers to employers. While we strive to provide reliable and high-quality recommendations, it is essential to understand that ArtisanOga does not explicitly endorse or recommend any specific Job Seeker. We strongly advise employers to conduct their own thorough research, carefully evaluate the qualifications and suitability of Job Seekers, and make well-informed decisions when utilizing our services.

Please note that ArtisanOga shall not be held liable for any loss or damage incurred as a result of using our website or services. We provide the platform as a facilitator, and the ultimate responsibility lies with the employers to exercise due diligence and diligence in their hiring processes..</p>

        <p><strong><u>8. Limitation of Liability</u></strong></p>
        <p>To the fullest extent permitted by law, ArtisanOga excludes all liability for any loss, claim, or damage arising from your use of the website or services. If any liability is imposed by law, our liability is limited to the remedies specified in the applicable legislation.</p>

        <p><strong><u>9. Indemnity</u></strong></p>
        <p>You agree to indemnify and hold ArtisanOga and its affiliates, officers, directors, agents, employees, and partners harmless from any claims or damages arising out of your use of the website or any violation of these Terms and Conditions.</p>

        <p><strong><u>10. Termination</u></strong></p>
        <p>This Agreement is effective until terminated by ArtisanOga, and we may terminate it and your access to the website at any time without prior notice.</p>

        <p><strong><u>11. Disputes</u></strong></p>
        <p>If a dispute arises regarding the interpretation of this Agreement or the parties' rights and obligations, the parties shall follow a dispute resolution process, including discussions and mediation, as outlined in this Agreement.</p>

        <p><strong><u>12. General</u></strong></p>
        <p>Various provisions regarding interpretation, definitions, governing law, severability, notices, modifications, and other general matters are outlined in this section.</p>

        <p><strong><u>13. Payment</u></strong></p>
        <p>All fees related to job matching services provided by ArtisanOga must be paid through the ArtisanOga platform or corporate bank accounts. Do not make payments for job matching services to Job Seekers or third parties, except for the services provided by the Job Seekers after the connection by ArtisanOga.</p>
    </div>

    <div class="col-xs-12 col-md-12">
        <p><strong>14. Website Links</strong></p>
        <p>ArtisanOga may provide links to third-party websites, but we are not responsible for the contents or services provided by those websites. Any damages or loss arising from the use of linked websites are not the responsibility of ArtisanOga.</p>

        <p><strong>15. Use of Material on Site</strong></p>
        <p>The information contained on this website is for personal use only and may not be sold, used, or redistributed for any other purpose without ArtisanOga's prior written consent.</p>

        <p><strong>16. No Agency</strong></p>
        <p>ArtisanOga and its users acknowledge and agree that ArtisanOga acts solely as a platform for connecting Job Seekers with employers. ArtisanOga is not an agent, representative, or partner of any Job Seeker or employer. The relationship between ArtisanOga and its users is strictly limited to the provision of the platform and related services.

ArtisanOga does not have the authority to act as an agent for any Job Seeker or employer, nor does it have the power to create any legal obligations on their behalf. ArtisanOga does not have control over the actions or conduct of Job Seekers or employers outside of the platform.

ArtisanOga and its users understand that any arrangements or agreements made between Job Seekers and employers are solely their responsibility. ArtisanOga does not assume any liability or responsibility for the actions, omissions, or representations of Job Seekers or employers, including but not limited to the quality of services provided, the accuracy of information, or any disputes that may arise.

Job Seekers and employers using the ArtisanOga platform agree to release ArtisanOga from any claims, demands, or damages, whether known or unknown, arising out of or in any way connected with the actions or conduct of other users or third parties.

By using the ArtisanOga platform, Job Seekers and employers acknowledge that they are entering into agreements directly with each other, without the involvement or agency of ArtisanOga. They agree to resolve any disputes or issues arising from their interactions independently and without involving ArtisanOga, except as explicitly provided in the dispute resolution process outlined in the Terms of Service.</p>

        <p><strong>17. Circumstances beyond ArtisanOga’s Control</strong></p>
        <p>Users acknowledge that there may be circumstances beyond ArtisanOga's reasonable control that could lead to a failure or delay in performing obligations. Such unforeseen events or circumstances, including but not limited to acts of God, natural disasters, government actions, labor disputes, or technical failures, may impact the ability to fulfill obligations in a timely manner. In such cases, ArtisanOga shall not be held liable for any resulting consequences or damages. ArtisanOga will make reasonable efforts to mitigate the effects of such circumstances and to promptly communicate any relevant information or updates to the users. In the event of a failure or delay due to circumstances beyond its reasonable control, ArtisanOga and its users will work together in good faith to find alternative solutions or make appropriate adjustments to accommodate the situation. ArtisanOga shall not be deemed to be in breach of any obligations under these circumstances, and the users shall not be entitled to any claims, damages, or remedies against ArtisanOga arising from such failure or delay.</p>

        <p><strong>18. Entire Agreement</strong></p>
        <p>These Terms and Conditions, along with our Privacy Policy, constitute the entire agreement between you and ArtisanOga regarding the use of our website and services.</p>

        <p><strong>19. Survival</strong></p>
        <p>Any clauses capable of surviving termination of this Agreement shall continue to be in effect.</p>

        <p><strong>20. Contact Us</strong></p>
        <p>If you have any questions or concerns about these Terms and Conditions, please contact us at info@artisanoga.com.</p>
    </div>

</div>

<!-- End Terms of Service Area -->
@endsection
