
let category = 0;
let workErrors = []
const workPhotoError = $("#work_photos_error");

function page_1(){
    if( document.getElementById("imgInp").files.length == 0){
        document.getElementById("hide-passport-msg").style.display = "block"
    }else{
        const first_name =  $("#first_name").val();
        if (first_name !== ""){
            $("#first_name_error").text("")
            const last_name =  $("#last_name").val();
            if (last_name !== ""){
                $("#last_name_error").text("")
                const email =  $("#email").val();
                if (email !== ""){
                    $("#email_error").text("")
                        const password =  $("#password").val();
                        if (password !== "" ){
                            $("#password_error").text("")
                                console.log("password is ", password)
                            const confirm_password =  $("#confirm_password").val();
                            if (confirm_password !== "" ){
                                console.log("confirm password is ", confirm_password)
                                if (confirm_password === password ){
                                    console.log("confirm password is correct")
                                    $("#confirm_password_error").text("")
                                    const phones =  $("#phone").val();
                                    if (phones !== "" ){
                                        const gender = $('#gender').find(":selected").val();

                                        if (gender !== "" ){
                                            $("#gender_error").text("")

                                            form1.style.left = "-120%"
                                            form2.style.left = "10%"
                                            step2.style.transition = "1s"
                                            move(bar2)
                                            window.scrollTo({ top: 0, behavior: 'smooth' });
                                        }else{
                                            $("#gender_error").text("Gender is required")
                                            $("#gender_error").css("display", "block")
                                        }
                                    }else{
                                        $("#phone_error").text("Phone is required")
                                        $("#phone_error").css("display", "block")

                                    }
                                }else{
                                    $("#confirm_password_error").text("Password does not match. Confirm password again")
                                    $("#confirm_password_error").css("display", "block")
                                    console.log("confirm password is not correct")
                                }
                            }else{
                                $("#confirm_password_error").text("Confirm Password is Required")
                                $("#confirm_password_error").css("display", "block")
                                console.log("password is not correct")
                            }
                        }else{
                            $("#password_error").text("Password is Required")
                            $("#password_error").css("display", "block")
                        }
                }else{
                    $("#email_error").text("Email is Required")
                    $("#email_error").css("display", "block")
                }
            }else{
                $("#last_name_error").text("Last Name is Required")
                $("#last_name_error").css("display", "block")
            }
        }else{
            $("#first_name_error").text("First Name is Required")
            $("#first_name_error").css("display", "block")
        }
    }
}

function page_2(){
    const date_of_birth =  $("#datepicker").val();
    if (date_of_birth !== "" ){
        $("#date_of_birth_error").text("")
        const job_type =  $('#job_type').find(":selected").val();
        if (job_type !== "" ){
            $("#job_type_error").text("")

            const street_address =  $("#street_address").val();
            if (street_address !== "" ){
                $("#street_address_error").text("")

                const country =   $('#country').find(":selected").val();
                if (country !== "" ){
                    $("#country_error").text("")

                    const states =   $('#states').find(":selected").val();
                    if (states !== "" ){
                        $("#states_error").text("")

                        const city =  $("#city").val();
                        if (city !== "" ){
                            $("#city_error").text("")

                            form2.style.left = "-120%"
                            form3.style.left = "10%"
                            step3.style.transition = "1s"
                            move(bar3)
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        }else{
                            $("#city_error").text("City is required")
                            $("#city_error").css("display", "block")
                        }
                    }else{
                        $("#states_error").text("State of Residence is required")
                        $("#states_error").css("display", "block")
                    }
                }else{
                    $("#country_error").text("Country is required")
                    $("#country_error").css("display", "block")
                }
            }else{
                $("#street_address_error").text("Address is required")
                $("#street_address_error").css("display", "block")
            }
        }else{
            $("#job_type_error").text("Job Type is required")
            $("#job_type_error").css("display", "block")
        }
    }else{
        $("#date_of_birth_error").text("Date of birth is required")
        $("#date_of_birth_error").css("display", "block")
    }
}
function validateInputWorkImages(){
    errors = []; // Clear previous messages
    const fileInput = document.getElementById('workPhotos');
    const files = fileInput.files;

    // Validation settings
    const minFiles = 1; // Maximum number of files
    const maxSize = 10 * 1024 * 1024; // Maximum size (2 MB)
    const allowedTypes = ['image/jpeg', 'image/png']; // Allowed file types

    let valid = true;
    category = Number(category);


    // Check number of files
    if (category === parseInt(1) ||
        category === parseInt(2) ||
        category === parseInt(8) ||
        category === parseInt(9) ||
        category === parseInt(10) ||
        category === parseInt(16)) {

        // Check number of files
        if (files.length < minFiles) {
            workErrors.push("Your work picture is required.")
            valid = false;
        }

        if (files.length > 0){

            // Check each file
            for (let i = 0; i < files.length; i++) {
                const file = files[i];

                // Check file size
                if (file.size > maxSize) {
                    workErrors.push(`${file.name} is too large. Maximum size is 10 MB.</p>`)
                    valid = false;
                }

                // Check file type
                if (!allowedTypes.includes(file.type)) {
                    valid = false;
                    workErrors.push(`${file.name} has an invalid file type. Allowed types are: ${allowedTypes.join(', ')}.`)
                }
            }

            // Prevent form submission if validation fails
            if (valid) {
                return true;
            }else {
                return  false;
            }
        }
    }else {
        return true;
    }

}
function validateWorkImages(){
    let errorMsg = "";
    const categories =   $('#categories').find(":selected").val();
    if (categories !== "" ){
        $("#categories_error").text("")
        const artisan_skills =   $('select[name="artisan_skills[]"]').val();
        if (artisan_skills.length > 0 ){
            $("#artisan_skills_error").text("")
            const years_of_experience =   $('#experience').val();
            if (years_of_experience !== "" ){
                $("#experience_error").text("")
                const description = $('#description').val();
                if (description !== "" ){
                    $("#description_error").text("")
                    workPhotoError.text("")

                    category = categories
                    if (validateInputWorkImages()){
                        form6.style.left = "-120%"
                        form7.style.left = "10%"
                        step6.style.transition = "1s"
                        move(bar7)
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }else{
                        let ul = document.createElement("ul");
                        // ul.classList.add("alert alert-danger");
                        workErrors.forEach(function (error){ var li = document.createElement("li");
                            li.textContent = error;
                            ul.appendChild(li)
                            console.log("error: ", error)

                        });
                        workPhotoError.html(ul)

                    }
                }else{
                    $("#description_error").text("Description is required")
                    $("#description_error").css("dsisplay", "block")
                }
            }else{
                $("#experience_error").text("Years of Experience is required. Put 0 if you don't have any")
                $("#experience_error").css("display", "block")
            }
        }else{
            $("#artisan_skills_error").text("Select your skill(s)")
            $("#artisan_skills_error").css("display", "block")
        }
    }else{
        $("#categories_error").text("Select your category")
        $("#categories_error").css("display", "block")
        document.getElementById('#categories_error').scrollIntoView()

    }

}
function validate_category(){

    const categories =   $('#categories').find(":selected").val();
    if (categories !== "" ){
        $("#categories_error").text("")
        const artisan_skills =   $('select[name="artisan_skills[]"]').val();
        if (artisan_skills.length > 0 ){
            $("#artisan_skills_error").text("")
            const years_of_experience =   $('#experience').val();
            if (years_of_experience !== "" ){
                $("#experience_error").text("")
                const description = $('#description').val();
                if (description !== "" ){
                    $("#description_error").text("")
                    workPhotoError.text("")
                    form5.style.left = "-120%"
                    form6.style.left = "10%"
                    step5.style.transition = "1s"
                    move(bar6)
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }else{
                    $("#description_error").text("Description is required")
                    $("#description_error").css("dsisplay", "block")
                }
            }else{
                $("#experience_error").text("Years of Experience is required. Put 0 if you don't have any")
                $("#experience_error").css("display", "block")
            }
        }else{
            $("#artisan_skills_error").text("Select your skill(s)")
            $("#artisan_skills_error").css("display", "block")
        }
    }else{
        $("#categories_error").text("Select your category")
        $("#categories_error").css("display", "block")
        document.getElementById('#categories_error').scrollIntoView()

    }
}
function validate_education_qualification(){

    const education_qualification = $('#education_qualification').find(":selected").val();
    if (education_qualification !== "" ){
        $("#education_qualification_error").text("")
        form3.style.left = "-120%"
        form4.style.left = "10%"
        step3.style.transition = "1s"
        move(bar4)
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }else{
        $("#education_qualification_error").text("Educational Qualification is required")
        $("#education_qualification_error").css("display", "block")
        $('body').scrollTo('#education_qualification_error');
    }
}
function validate_work_experience(){

    const employment_history = $('#employment_history').find(":selected").val();
    if (employment_history !== "" ){
        $("#employment_history_error").text("")
        form4.style.left = "-120%"
        form5.style.left = "10%"
        step4.style.transition = "1s"
        move(bar5)
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }else{
        $("#employment_history_error").text("Employment History is required")
        $("#employment_history_error").css("display", "block")
        $('body').scrollTo('#employment_history_error');
    }
}
function validate_guarantor(){

    const guarantor_name = $('#guarantor_name').val();
    if (guarantor_name !== "" ){
        $("#guarantor_name_error").text("")
        const guarantor_phone = $('#guarantor_phone').val();
        if (guarantor_phone !== "" ){
            $("#guarantor_phone_error").text("")
            const guarantor_address = $('#guarantor_address').val();
            if (guarantor_address !== "" ){
                $("#guarantor_address_error").text("")
                // if($('#agreement').is(":checked")){
                //     submit_form()
                // }else{
                //     alert("You need to accept our terms before continuing")
                // }
            }else{
                $("#guarantor_address_error").text("Guarantor address is required")
                $("#guarantor_address_error").css("display", "block")
            }
        }else{
            $("#guarantor_phone_error").text("Guarantor Phone is required")
            $("#guarantor_phone_error").css("display", "block")
        }
    }else{
        $("#guarantor_name_error").text("Guarantor Name is required")
        $("#guarantor_name_error").css("display", "block")
    }
}

function submit_form(){
    const first_name =  $("#first_name").val();
    const last_name =  $("#last_name").val();
    const email =  $("#email").val();
    const confirm_email =  $("#confirm_email").val();
    const password =  $("#password").val();
    const confirm_password =  $("#confirm_password").val();
    const phones =  $("#phone").val();
    const date_of_birth =  $("#datepicker").val();
    const job_type =  $('#job_type').find(":selected").val();
    const street_address =  $("#street_address").val();
    const country =   $('#country').find(":selected").val();
    const states =   $('#states').find(":selected").val();
    const city =  $("#city").val();
    const categories =   $('#categories').find(":selected").val();
    const artisan_skills =   $('select[name="artisan_skills[]"]').val();
    const years_of_experience =   $('#experience').val();
    const description = $('#description').val();
    const education_qualification = $('#education_qualification').find(":selected").val();
    const employment_history = $('#employment_history').find(":selected").val();
    const guarantor_name = $('#guarantor_name').val();
    const guarantor_phone = $('#guarantor_phone').val();
    const guarantor_address = $('#guarantor_address').val();
    const guarantor_email = $('#guarantor_email').val();
    const employment_description = $('#employment_description').val();
    const employment_end_year = $('#employment_end_year').val();
    const employment_start_year = $('#employment_start_year').val();
    const employment_role = $('#employment_role').val();
    const employment_company_name = $('#employment_company_name').val();
    const school_description = $('#school_description').val();
    const school_year = $('#school_year').val();
    const course_name = $('#course_name').val();
    const school_name = $('#school_name').val();
    const gender = $('#gender').val();
    $('#submit-btn').html("Please Wait...")
    console.log( $('#submit-btn'))
    const formData = new FormData();
    const passport = document.querySelector('#imgInp');
    const resume = document.querySelector('#resume');

    formData.append("passport", passport.files[0]);
    formData.append("resume", resume.files[0]);
    formData.append("first_name", first_name);
    formData.append("gender", gender);
    formData.append("last_name", last_name);
    formData.append("email", email);
    formData.append("confirm_email", confirm_email);
    formData.append("password", password);
    formData.append("confirm_password", confirm_password);
    formData.append("phone", phones);
    formData.append("DateOfBirth", date_of_birth);
    formData.append("job_type", job_type);
    formData.append("StreetAddress", street_address);
    formData.append("country", country);
    formData.append("states", states);
    formData.append("city", city);
    formData.append("categories", categories);

    for (var i = 0; i < artisan_skills.length; i++) {
        formData.append('artisan_skills[]', artisan_skills[i]);
    }
    formData.append("years_of_experience", years_of_experience);
    formData.append("description", description);
    formData.append("education_qualification", education_qualification);
    formData.append("employment_history", employment_history);
    formData.append("guarantor_name", guarantor_name);
    formData.append("guarantor_phone", guarantor_phone);
    formData.append("guarantor_address", guarantor_address);
    formData.append("guarantor_email", guarantor_email);
    formData.append("employment_description", employment_description);
    formData.append("employment_end_year", employment_end_year);
    formData.append("employment_start_year", employment_start_year);
    formData.append("employment_role", employment_role);
    formData.append("employment_company_name", employment_company_name);
    formData.append("school_description", school_description);
    formData.append("school_year", school_year);
    formData.append("course_name", course_name);
    formData.append("school_name", school_name);

        window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = window.Laravel.csrfToken;
        axios.post('https://artisanoga.com/register/artisan/step/one/save', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function (response){
            window.location.href = "https://artisanoga.com/account/login?id=" + makeid(50) + "&pass=" + makeid(30)
            console.log("response ", response)
        }).catch(function (err){
            console.log("error is ", err)
        }).finally(function (){
            $('#submit-btn').html("Submit")
        })
}
function makeid(length) {
    let result = '';
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    const charactersLength = characters.length;
    let counter = 0;
    while (counter < length) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
        counter += 1;
    }
    return result;
}
