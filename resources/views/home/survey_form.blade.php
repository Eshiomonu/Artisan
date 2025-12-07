@extends('home.layouts.content')
@section('content')
    <style>
        .form-group{
        }
    </style>
    <!-- Start Page Banner Area -->
    <div class="page-banner-area item-bg-three">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-banner-content">
                        <h2>Client Satisfaction Survey</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page Banner Area -->

    <!-- Start About Area -->
    <form action="{{ url("survey-form") }}" method="POST">
        @csrf
        <div class="about-area pt-100 center post-a-new-job-box">
            <div class="container col-lg-8">
                @include("shared.components.alert")

                <div>
                    @include("shared.components.alert")
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            <div>{{$error}}</div>
                        @endforeach
                    @endif
                </div>
              <h2 class="mb-4">Client Satisfaction Survey</h2>
                <p>We greatly value your opinion and want to ensure that your experience with our products/services meets or exceeds your expectations. In our continuous effort to improve and provide the best possible experience, we kindly request a few minutes of your time to participate in our Customer Satisfaction Survey.</p>
                <div class="form-group mb-4">
                    <label for="" class="mb-3">* 1. How satisfied are you with our customer service?</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Very Satisfied" type="radio" name="satisfied_with_customer" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            Very Satisfied
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Averagely Satisfied" type="radio" name="satisfied_with_customer" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Averagely Satisfied
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Not Satisfied" type="radio" name="satisfied_with_customer" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Not Satisfied
                        </label>
                    </div>
                    <div>
                        <p>If not satisfied(please state your reasons)</p>
                        <textarea name="not_satisfied_message" id="" cols="0" rows="5" class="form-control"></textarea>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="" class="mb-3">* 2.  How satisfied were you with the delivery time of your recent request?</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Extremely Satisfied" type="radio" name="satisfied_with_delivery" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            Extremely Satisfied
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Extremely Dissatisfied" type="radio" name="satisfied_with_delivery" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Extremely Dissatisfied
                        </label>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="" class="mb-3">* 3. How would you rate the accuracy of the estimated delivery date provided during the request process?</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Very Accurate" type="radio" name="accuracy_with_delivery" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            Very Accurate
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Neutral" type="radio" name="accuracy_with_delivery" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Neutral
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Very Inaccurate" type="radio" name="accuracy_with_delivery" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Very Inaccurate
                        </label>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="" class="mb-3">* 4. Did you receive any notifications or updates about the status of your delivery??</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Yes, Regularly" type="radio" name="status_of_delivery" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            Yes, Regularly
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Yes, Occasionally" type="radio" name="status_of_delivery" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Yes, Occasionally
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="No" type="radio" name="status_of_delivery" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            No
                        </label>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="" class="mb-3">* 5. How satisfied are you with the candidate(s) you hired from ArtisanOga?</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Extremely Satisfied" type="radio" name="satisfied_with_candidate" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            Extremely Satisfied
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Satisfied" type="radio" name="satisfied_with_candidate" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Satisfied
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Extremely Dissatisfied" type="radio" name="satisfied_with_candidate" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Extremely Dissatisfied
                        </label>
                    </div>
                </div>
                <div class="form-group mb-4 mb-3">
                    <label for="" class="mb-3">* 6. How well did the applicants' resumes or profiles reflect their skills, experiences, and suitability for the role?</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Very Well" type="radio" name="resume_and_skills" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            Very Well
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Moderately Well" type="radio" name="resume_and_skills" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Moderately Well
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Not Well at All" type="radio" name="resume_and_skills" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Not Well at All
                        </label>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="" class="mb-3">*7 How likely are you to recommend our services to others?</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Very likely" type="radio" name="recommend_services" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            Very likely
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Likely" type="radio" name="recommend_services" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Likely
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" value="Very unlikely" type="radio" name="recommend_services" id="flexRadioDefault2">
                        <label class="form-check-label" for="flexRadioDefault2">
                            Very unlikely
                        </label>
                    </div>

                    <button type="submit" class="btn default-btn">Done</button>
                </div>
            </div>
        </div>
    </form>
@endsection
