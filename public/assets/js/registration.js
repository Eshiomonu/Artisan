
/*------------------- View and check size of Image before Upload --------------------------*/

imgInp.onchange = evt => {
    const [file] = imgInp.files
    if (file) {
        blah.src = URL.createObjectURL(file)
    }
}
let check_passport = 0
$('#imgInp').bind('change', function() {
    if(this.files[0].size > 2000000){
        console.log("more than required")
        document.getElementById("passport-alert").style.display = "block"
        let check_passport = 1
    }else{
        document.getElementById("passport-alert").style.display = "none"
        document.getElementById("hide-passport-msg").style.display = "none"

        let check_passport = 0
        console.log(check_passport)
    }
});
/*------------------- Email and phone verification --------------------------*/

let type = "POST";
let ajaxurl = "/register/check-data"
let check_email = 0
let check_phone = 0
let name = ""
$('#email').on("keyup", function (){
    let formData = {
        email: $('#email').val(),
        "_token": "{{ csrf_token() }}",
    };
    check_email = validateData(type, ajaxurl, formData)
})
$('#phone').on("keyup", function (){
    let formData = {
        "_token": "{{ csrf_token() }}",
        phone: $('#phone').val(),
    };
    check_phone = validateData(type, ajaxurl, formData)
})


/*------------------- Education Qualification--------*/

const year = document.getElementById("year");
const course = document.getElementById("course");
const education = document.getElementById("education");
education.style.display = "none"
$('#education_qualification').change(function(){
    const education_qualification = $(this).val();
    if (education_qualification !== ""){
        if(education_qualification == "primary" || education_qualification == "secondary" ){
            year.classList.remove("col-md-6");
            year.classList.add("col-12");
            course.style.display = "none"
            education.style.display = "block"

        }else if(education_qualification === "No Education"){
            education.style.display = "none"

        }else{
            year.classList.add("col-md-6");
            education.style.display = "block"
            course.style.display = "block"

        }
    }else {
        education.style.display = "none"
    }
})
/*------------------- Employment History--------*/
const employment_history_box = document.getElementById('employment-history-box');
employment_history_box.style.display = "none"
$('#employment_history').change(function(){
    const employment_history = $(this).val();
    if(employment_history == "Employment History"){
        employment_history_box.style.display = "block"
    }else{
        employment_history_box.style.display = "none"

    }
})

/*------------------- Sign up form animation --------------------------*/
const form1 = document.getElementById("form-item-1")
const form2 = document.getElementById("form-item-2")
const form3 = document.getElementById("form-item-3")
const form4 = document.getElementById("form-item-4")
const form5 = document.getElementById("form-item-5")
const form6 = document.getElementById("form-item-6")
const form7 = document.getElementById("form-item-7")
const submit = document.getElementById("submit")

const next1 = document.getElementById("next1")
const next2 = document.getElementById("next2")
const next3 = document.getElementById("next3")
const next4 = document.getElementById("next4")
const next5 = document.getElementById("next5")
const next6 = document.getElementById("next6")

const back1 = document.getElementById("back1")
const back2 = document.getElementById("back2")
const back3 = document.getElementById("back3")
const back4 = document.getElementById("back4")
const back5 = document.getElementById("back5")
const back6 = document.getElementById("back6")

const step1 = document.getElementById("step-1")
const step2 = document.getElementById("step-2")
const step3 = document.getElementById("step-3")
const step4 = document.getElementById("step-4")
const step5 = document.getElementById("step-5")
const step6 = document.getElementById("step-6")

const bar1 = document.getElementById("bar-1")
const bar2 = document.getElementById("bar-2")
const bar3 = document.getElementById("bar-3")
const bar4 = document.getElementById("bar-4")
const bar5 = document.getElementById("bar-5")
const bar6 = document.getElementById("bar-6")
const bar7 = document.getElementById("bar-7")
move(bar1)

next1.onclick = function (){
    // if(check_phone == 0 && check_email == 0 && check_passport == 0){
    page_1();

}
next2.onclick = function (){
    page_2();
}
next3.onclick = function (){
   validate_education_qualification()
}
next4.onclick = function (){
    validate_work_experience()
}
next5.onclick = function (){
    validate_category()
}
next6.onclick = function (){
    validateWorkImages()
}


back1.onclick = function (){
    form1.style.left = "10%"
    form2.style.left = "120%"
    remove(bar2)
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
back2.onclick = function (){
    form1.style.left = "-120%"
    form2.style.left = "10%"
    form3.style.left = "120%"
    remove(bar3)
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
back3.onclick = function (){
    form2.style.left = "-120%"
    form3.style.left = "10%"
    form4.style.left = "120%"
    remove(bar4)
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
back4.onclick = function (){
    form3.style.left = "-120%"
    form4.style.left = "10%"
    form5.style.left = "120%"
    remove(bar5)
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
back5.onclick = function (){
    form4.style.left = "-120%"
    form5.style.left = "10%"
    form6.style.left = "120%"
    remove(bar6)
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
back6.onclick = function (){
    form5.style.left = "-120%"
    form6.style.left = "10%"
    form7.style.left = "120%"
    remove(bar7)
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
function move(elem) {
    elem.style.transition = "2s"
    elem.style.width = "100%"
}
function remove(elem) {
    elem.style.transition = "2s"
    elem.style.width = "0%"
}


function validateData(type, ajaxurl, formData){
    $.ajax({
        type: type,
        url: ajaxurl,
        data: formData,
        dataType: 'json',
        success: function (data) {
            const email_alert = document.getElementById("email-alert")
            const phone_alert = document.getElementById("phone-alert")
            if(data.name == "email" && data.email == 1){
                check_email = data.email
                name = data.name
                email_alert.style.display = 'block'
            }
            else  if(data.name == "phone" && data.phone == 1){
                phone_alert.style.display = 'block'
                check_phone = data.phone
                name = data.name
            } else  if(data.name == "email" && data.email == 0){
                email_alert.style.display = 'none'
                check_email = data.email
                name = data.name
            }else  if(data.name == "phone" && data.phone == 0){
                phone_alert.style.display = 'none'
                check_phone = data.phone
                name = data.name
            }
        },
        error: function (data) {
            console.log('Error:', data);
        }
    });
}

