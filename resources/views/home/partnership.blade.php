
@extends('home.layouts.content')
@section("title","Contact Us for a Call Back - Inquiries, Support, or Assistance")
@section("description", "Need assistance or have inquiries? Contact ArtisanOga for prompt support. Fill out our contact form to request a call back.")
@section("canonical", "https://artisanoga.com/contact-us")
@section('keywords', "")
@section('content')
    <div class="contact-area ptb-100">

        <div class="container">
            <div class="col-12 offset-md-2 col-md-8 offset-lg-2 col-lg-8">
                <p>
                <h2 class="mb-3 mt-4">Partner with ArtisanOga</h2>
                <p>
                    At ArtisanOga, we are committed to connecting skilled workers with decent employment opportunities. Our partnership program is designed to empower job agencies, field recruiters, and skill training academies by providing them with tools, incentives, and a seamless recruitment platform.
                <h3 class="mt-4 mb-3">Who Can Partner with Us?</h3>
                <h4 class="mb-3"> 1. Job Agencies</h4>
                Job agencies can leverage ArtisanOga’s platform to connect job seekers with hiring companies efficiently. As a job agency, you can:
                <ol class="my-3">
                    <li> Post job openings on behalf of your hiring clients</li>
                    <li> Register and manage candidates, allowing them to apply for all job listings on the platform</li>
                    <li> Earn fees when candidates you sign up secure jobs through ArtisanOga</li>
                    <li>No Cost to Join – Our platform is completely free for job agencies!</li>
                </ol>
                </p>
                <p>
                    Join Us Today! Get started by signing up as a partner.
                </p>
                <a href="{{ url("partners/sign-up") }}" class="default-btn my-4"> Sign-Up</a>

                </p>
                <p>
                <h4 class="mb-3"> 2. Field Recruiters </h4>
                Do you help connect people to job opportunities? ArtisanOga rewards field recruiters for bringing candidates onto the platform.
                <ol class="my-2">
                    Here’s how you earn:
                    <li><span>₦5,000</span> for each candidate under you who secures a job.</li>
                    <li><span>₦2,500</span> for each candidate who is shortlisted for an interview and attends but does not get the job.</li>
                </ol>
                <p>
                    By signing up candidates, you help them access verified job opportunities while earning rewards for your efforts.
                </p>
                <p>
                    Join Us Today! Get started by signing up as a partner.

                </p>
                <a href="{{ url("partners/sign-up") }}" class="default-btn my-4"> Sign-Up</a>

                </p>
                <p>
                <h4 class="mb-3"> 3. Skill Training Academies </h4>
                Training academies can enhance the value they offer their students by ensuring they don’t just learn skills but also gain access to job opportunities. Through this partnership:
                <ol class="my-2">
                    <li>
                        Graduates of your academy can apply for jobs on ArtisanOga for free
                    </li>
                    <li>
                        Your academy becomes a trusted pathway to employment, increasing enrollment and reputation
                    </li>
                </ol>
                <p>
                    Join Us Today! Get started by signing up as a partner.
                </p>
                <a href="{{ url("partners/sign-up") }}" class="default-btn my-4"> Sign-Up</a>
                </p>
                <p>
                <h4 class="mb-3"> Why Partner with ArtisanOga? </h4>
                <ol>
                    <li><span>Expand your reach</span> – Gain access to thousands of job seekers and hiring companies.</li>
                    <li><span>Increase job placements</span> – Help skilled workers secure employment faster</li>
                    <li><span>Earn while making an impact</span> – Whether you're a recruiter, agency, or training center, our partnership model benefits both you and the job seekers</li>
                </ol>
                </p>
            </div>
        </div>
    </div>
@endsection
