
const first_name =  $("#first_name");
const last_name =  $("#last_name");
const email =  $("#email");
const confirm_email =  $("#confirm_email");
const password =  $("#password");
const confirm_password =  $("#confirm_password");
const phones =  $("#phone");
const date_of_birth =  $("#datepicker");
const job_type =  $('#job_type').find(":selected");
const street_address =  $("#street_address");
const country =   $('#country').find(":selected");
const states =   $('#states').find(":selected");
const city =  $("#city");
const categories =   $('#categories').find(":selected");
const artisan_skills =   $('select[name="artisan_skills[]"]');
const years_of_experience =   $('#experience');
const description = $('#description');
const education_qualification = $('#education_qualification').find(":selected");
const employment_history = $('#employment_history').find(":selected");
const guarantor_name = $('#guarantor_name');
const guarantor_phone = $('#guarantor_phone');
const guarantor_address = $('#guarantor_address');
const guarantor_email = $('#guarantor_email');
const employment_description = $('#employment_description');
const employment_end_year = $('#employment_end_year');
const employment_start_year = $('#employment_start_year');
const employment_role = $('#employment_role');
const employment_company_name = $('#employment_company_name');
const school_description = $('#school_description');
const school_year = $('#school_year');
const course_name = $('#course_name');
const school_name = $('#school_name');

first_name.keyup(function (){
    $("#first_name_error").text("")

})
last_name.keyup(function (){
    $("#last_name_error").text("")
})
email.keyup(function (){
    $("#email_error").text("")
})
confirm_email.keyup(function (){
    $("#confirm_email_error").text("")
})
password.keyup(function (){
    $("#password_error").text("")
})
confirm_password.keyup(function (){
    $("#confirm_password_error").text("")
})
phones.keyup(function (){
    $("#phone_error").text("")
})
phones.keyup(function (){
    $("#phone_error").text("")
})
date_of_birth.on('input', function (){
    $("#date_of_birth_error").text("")
})
$(document).on('change', "#job_type", function (){
    $("#job_type_error").text("")
})
$(document).on('change', "#country", function (){
    $("#country_error").text("")
})
$(document).on('change', "#education_qualification", function (){
    $("#education_qualification_error").text("")
})
$(document).on('change', "#categories", function (){
    $("#categories_error").text("")
})
$(document).on('change', "#artisan_skills", function (){
    $("#artisan_skills_error").text("")
})
$(document).on('change', "#employment_history", function (){
    $("#employment_history_error").text("")
})
street_address.keyup(function (){
    $("#street_address_error").text("")
})
city.keyup(function (){
    $("#city").text("")
})
years_of_experience.keyup(function (){
    $("#experience_error").text("")
})
description.keyup(function (){
    $("#description_error").text("")
})
guarantor_name.keyup(function (){
    $("#guarantor_name_error").text("")
})
guarantor_address.keyup(function (){
    $("#guarantor_address_error").text("")
})

guarantor_phone.keyup(function (){
    $("#guarantor_phone_error").text("")
})
