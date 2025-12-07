@extends('home.layouts.content')
@section("title","FAQ")
@section('content')
    <!-- Start Page Banner Area -->

    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>FAQ </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page Banner Area -->

    <!-- Start FAQ Area -->
    <div class="faq-area ptb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="faq-box-content">
                        <h3>Frequently Asked Questions</h3>


                        <form class="faq-search-form">
                            <div class="form-group">
                                <label><i class="flaticon-edit"></i></label>
                                <input class="form-control" type="text" placeholder="Keywords">
                            </div>

                            <div class="search-btn">
                                <button type="submit"><i class="ri-search-line"></i></button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8 col-md-12">
                    <h5>Our FAQs should answer most of your questions, but if you need any more information just drop us a line at info@artisanoga.com</h5>
                    <div class="faq-accordion">
                        <div class="accordion" id="FaqAccordion">
                            <div class="accordion-item">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                   1. What is ArtisanOga?
                                </button>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">
                                        <p>ArtisanOga is a revolutionary technology platform that connects businesses and individuals with skilled blue-collar workers and tradespeople across Nigeria. With a wide range of verified professionals screened according to each employer's requirements, ArtisanOga empowers employers to find the perfect fit for their vacancies and helps job seekers showcase their expertise and secure employment opportunities. Our user-friendly platform ensures a seamless and localized search process, promoting convenience, reliability, and efficiency in the blue-collar job market.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                   2. As an employer, how fast can I get the screened candidates for my interview?
                                </button>
                                <div id="collapseTwo" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">
                                        <p>As an employer on ArtisanOga, the time frame to receive screened candidates for your interview typically ranges from 3 to 10 working days  depending on the volume of your request and the specific requirements of your job listing..<br>
                                        For job listings with a high volume of applicants or positions that require specialized skills, it may take closer to the 10-working day range to ensure thorough screening and selection. Conversely, for job listings with a smaller pool of applicants or positions that align closely with readily available Job Seekers, the process can be completed within 3 working days or even sooner.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                    3. How many screened applicants do I get to hire for each vacancy?
                                </button>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">
                                        <p>The number of screened applicants you get to interview for each vacancy depends on the package you have subscribed to. We offer different subscription packages with varying benefits and features to cater to the diverse needs of our employers.</p>
                                    </div>
                                </div>
                            </div>


                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false"
                                        aria-controls="collapseFour">
                                    4. Can I get more screened candidates to interview if I’m unable to hire from the first set of screened candidates?
                                </button>
                                <div id="collapseFour" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">
                                        Yes, if you are unable to hire from the first set of screened candidates, you have the option to receive additional screened candidates for interview. At ArtisanOga, we understand that finding the right fit for your vacancy is crucial, and we aim to provide you with the necessary support.<br>

                                            Depending on the package you have subscribed to, we offer the benefit of accessing additional screened candidates at no extra cost. Our premium packages often include the advantage of a larger pool of qualified candidates, allowing you to explore alternative options and select the best candidate for your organization.<br>

                                        If the initial set of screened candidates did not meet your specific requirements or if you would like to consider more candidates before making a final decision, you can reach out to our support team or refer to your package details for information on how to request additional screened candidates.<br>

                                        Our goal is to ensure that you have the opportunity to make an informed hiring decision by providing you with a diverse range of qualified candidates. We strive to offer flexibility and assistance throughout the hiring process, enabling you to find the ideal candidate for your vacancy.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive" aria-expanded="false"
                                        aria-controls="collapseFive">
                                    5. Can I post a job for free?
                                </button>
                                <div id="collapseFive" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">
                                        Yes. We enable employers who opt for our free package to post jobs and receive applicants in their dashboard. But only premium subscribers receive screened candidates in order to make hiring easier and faster. We understand the importance of finding the right candidate for your vacancies, and our screening process ensures that you receive qualified and suitable applicants.

                                        By charging a fee for the screening and assignment process, we can maintain the quality and reliability of our services. This fee covers the efforts we put into sourcing, screening, and matching candidates to your specific job requirements.
                                    </div>
                                </div>
                            </div>


                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    6.How do I post a job listing on ArtisanOga?
                                </button>
                                <div id="collapseSix" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">
                                        Posting a job listing is easy. Simply create a business account and log in to your ArtisanOga account, navigate to the "Post a Job" section, and provide details about the services you need. Be specific about your requirements, preferred budget, and timeline to attract the most suitable Job Seekers.
                                    </div>
                                </div>
                            </div>
                                
                                
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    7.What should I do if I have issues with a Job Seeker?
                                </button>
                                <div id="collapseSeven" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">If you encounter any issues with a Job Seeker, we recommend trying to resolve the matter through open communication first. Discuss your concerns with the Job Seeker and see if you can find a mutually agreeable solution. If the issue persists, you can contact our customer support team for further assistance.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    8.Can I leave feedback for a Job Seeker?
                                </button>
                                <div id="collapseSeven" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">Yes, ArtisanOga encourages users to leave feedback for Job Seekers they have hired. After the completion of a test/interview, you can provide your honest feedback, comments, and ratings on the Job Seeker's profile. Your feedback will help other users make informed decisions when selecting a Job Seeker.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    9.How do I contact ArtisanOga's customer support?
                                </button>
                                <div id="collapseSeven" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">If you have any questions, concerns, or need assistance, you can reach out to our customer support team through the "Contact Us" page on our website. We'll be happy to help you with any issues or inquiries you may have.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    10.Does ArtisanOga charge its candidates any fees?
                                </button>
                                <div id="collapseSeven" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">No, ArtisanOga does not charge any fees to candidates. Our services are free for job seekers. We aim to connect them with suitable employment opportunities without any additional costs. Our focus is on providing a seamless and accessible platform for both employers and candidates to connect and fulfill their respective needs.
                                    </div>
                                </div>
                            </div>


                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                    11.  I want to hire more than 10 people, do you offer any discount for bulk hiring?
                                </button>
                                <div id="collapseEight" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">Yes, ArtisanOga offers discounts for bulk hiring. We understand that hiring multiple candidates for your organization can be a significant investment, and we want to support your recruitment needs. Please contact our customer support team or refer to our pricing plans to discuss the details and available discounts for bulk hiring. We strive to provide flexible and cost-effective solutions to meet your hiring requirements.
                                    </div>
                                </div>
                            </div>


                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                    12.Are your services available nationwide?
                                </button>
                                <div id="collapseNine" class="accordion-collapse collapse"
                                     data-bs-parent="#FaqAccordion">
                                    <div class="accordion-body">
                                        Yes. Our services are available in all the 36 states of Nigeria including Abuja FCT.
                                    </div>
                                </div>
                            </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Start FAQ Area -->
@endsection
