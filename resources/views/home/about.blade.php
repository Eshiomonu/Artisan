@extends('home.layouts.content')
@section("title","About ArtisanOga: Empowering Blue-Collar Workers and Businesses")
@section("description", "Discover how ArtisanOga is reshaping the blue-collar recruitment landscape in Nigeria. Learn about the vision, mission, values, and the team driving the platform.")
@section("canonical", "https://artisanoga.com/public/index.php/about")
@section('keywords', "Blue-collar recruitment platform, Skilled job opportunities, ArtisanOga mission, Innovative job matching, Bridging talent gap, Empowering communities, Expert recruitment team, Meaningful job placements, Connecting workers, Skilled trades employment")
@section('content')

    <style>
        .single-pricing-table{
            padding-top: 10px;
        }
    </style>
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>About Us </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Banner Area -->
    <!-- Start About Area -->
    <div class="about-area pt-100">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="about-image" data-aos="fade-right" data-aos-delay="50" data-aos-duration="500">
                        <img src="{{asset('artisans/6.png')}}" alt="image">
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="about-content" data-aos="fade-left" data-aos-delay="70" data-aos-duration="700">
                        <h3>ABOUT US</h3>
                        <p>Founded in 2016, ArtisanOga started as an online directory for local artisans but has grown to become the only online recruitment services platform in Nigeria that offers training and placement of blue-collar workers into decent and fulfilling jobs.</p>
                        <p>We are focused on delivering the best in class services to all our clients and job-seekers. Our core business is attracting, selecting and managing blue-collar talents for a vast range of industries including fashion, banking, oil and gas, education, construction, agriculture, food & beverages, transportation, etc. We are also advocates for decent jobs and career enhancement, driving soft-skills training programs through our partner Jobberman Nigeria. In collaboration with our clients, we have also developed industry-leading managed services options that measure, control and reduce overall costs associated with contingent staffing. Quite simply, if you need the right blue-collar workers – we are the right partner for you!</p>
                        <p>Our team includes recruitment experts who are each focused on ensuring we deliver outstanding candidate sourcing, safety management and customer relations.</p>
                        <p>We utilize the skills of our experienced and dedicated staff members to provide specialized solutions for our clients. Whether yours is a small, medium or large company, ArtisanOga provides superior outcomes for blue-collar recruitment projects of any size.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End About Area -->


    <div class="job-seeker-area pt-100 pb-75">
        <div class="container">
            <div class="section-title">
                <h2>OUR VISION</h2>
                <p>To empower millions of blue-collar workers across Africa to access meaningful employment globally, and foster economic growth and prosperity in the region.</p>
            </div>
        </div>
    </div>
    <div class="job-seeker-area pt-20 pb-75">
        <div class="container">
            <div class="section-title">
                <h2>MISSION</h2>
                <p>To organize Africa’s informal labor market, where over 90% of jobs are found, by providing efficient recruitment services and reliable access to work opportunities.</p>
            </div>
        </div>
    </div>
    <div class="job-seeker-area pt-20 pb-75">
        <div class="container">
            <div class="section-title">
                <h2>CORE VALUES</h2>
                <p>When it comes to our Core Values, we are TIED: Trusted, Innovative, Excellent, and Dedicated.</p>
            </div>
        </div>
    </div>

    <br />
    <div class="pricing-area pb-75">
        <div class="container">
            <div class="section-title">
                <h2>Our Team</h2>

                <div class="section-layer-shape">
                    <img src="assets/images/layer-shape.png" alt="image">
                </div>
            </div>

            <div class="row justify-content-center align-items-end">

                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">
                        <div class="pricing-icon">
                            <img src="{{asset('_images/best_one_2__2_-removebg-preview.png')}}" alt="image">
                        </div>

                        <div class="pricing-header">
                            <h3>Victor Jibrin</h3>
                            <h4>Chief Executive Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/victorjibrin/" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">
                        <div class="pricing-icon">
                            <img src="{{asset('_images/cto.PNG')}}" alt="image" style="width: 500px !important;">
                        </div>
                        <div class="pricing-header">
                            <h3>Oshaba Samson</h3>
                            <h4>Chief Technology Officer</h4>
                        </div>
                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/oshabasamson" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/Temitope_-removebg-preview.png')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Temitope Oyetuyi</h3>
                            <h4>Head of Recruitment</h4>
                        </div>
                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/oyetuyi-temitope-48677b99/" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">
                        <div class="pricing-icon">
                            <img src="{{asset('_images/vic.png')}}" alt="image">
                        </div>

                        <div class="pricing-header">
                            <h3>Victoria Ibanga</h3>
                            <h4>Clients Service Manager</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/victoria-ibanga-ba236b149/" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/amion.png')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Emmanuel Amos</h3>
                            <h4>Talent Acq. Manager</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="http://www.linkedin.com/in/emmanuelamosa" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">
                        <div class="pricing-icon">
                            <img src="{{asset('_images/done-removebg-preview.png')}}" alt="image">
                        </div>
                        <div class="pricing-header">
                            <h3>Daniel Ajayi</h3>
                            <h4>Recruitment Officer</h4>
                        </div>
                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/daniel-folorunsho-ajayi/" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">
                        <div class="pricing-icon">
                            <img src="{{asset('_images/12.png')}}" alt="image" style="width: 200px">
                        </div>
                        <div class="pricing-header">
                            <h3>Amarachi Mgboji</h3>
                            <h4>Recruitment Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/amarachi-mgboji-ba154424b/" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/asi.png')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Clementina Asi</h3>
                            <h4>Recruitment Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="http://www.linkedin.com/in/clementinaasi" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/pic1.jpg')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Opeyemi Opayele</h3>
                            <h4>Recruitment Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/opeyemi-opayele-4322aa18a" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/pic2.jpg')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Odey Caleb</h3>
                            <h4>Recruitment Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/odey-caleb-891a6016b?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/afolabi.jpg')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Afolabi Timothy Atobatele</h3>
                            <h4>Recruitment Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/afolabi-atobatele-669179189 " target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/picture2.jpg')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Okezie Fortune</h3>
                            <h4>Recruitment Office Assistant</h4>
                            <div class="pricing-btn">
                                <a href="#" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/titi.png')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Adebayo Titilayo</h3>
                            <h4>Recruitment Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="#" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/mag.png')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Abiebamon Magdalene</h3>
                            <h4>Client Service Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="http://linkedin.com/in/magdalene-abiebamon-7b8b64270" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/dami.png')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Azeez Damilola</h3>
                            <h4>Client Service Assistant</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="https://www.linkedin.com/in/damilola-azeez-5804282b2?trk=contact-info" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="single-pricing-table" style="background-color: #ffa836 !important;">

                        <div class="pricing-icon">
                            <img src="{{asset('_images/chika.png')}}" alt="image" style="width: 200px">
                        </div>

                        <div class="pricing-header">
                            <h3>Emelogu Chika</h3>
                            <h4>Client Service Officer</h4>
                        </div>

                        <div class="pricing-btn">
                            <a href="http://www.linkedin.com/in/chika-emelogu-b3a341358" target="_blank" class="default-btn">Linkedin <i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>



@endsection
