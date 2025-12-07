
<!-- Start Copyright Area -->
<div class="copyrights-area">
    <div class="row align-items-center">
        <div class="col-lg-6 col-sm-6 col-md-6">
            <p><i class="ri-copyright-line"></i> 2025 <a href="#">artisanOga</a>. All rights reserved</p>
        </div>

    </div>
</div>
<!-- End Copyright Area -->

</div>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<!-- Links of JS files -->
<script src="{{asset('assets/js/jquery.min.js')}}"></script>
<script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.meanmenu.js')}}"></script>
<script src="{{asset('assets/js/owl.carousel.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.appear.js')}}"></script>
<script src="{{asset('assets/js/odometer.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
<script src="{{asset('assets/js/fancybox.min.js')}}"></script>
<script src="{{asset('assets/js/selectize.min.js')}}"></script>
<script src="{{asset('assets/js/TweenMax.min.js')}}"></script>
<script src="{{asset('assets/js/aos.js')}}"></script>
<script src="{{asset('assets/js/metismenu.min.js')}}"></script>
<script src="{{asset('assets/js/simplebar.min.js')}}"></script>
<script src="{{asset('assets/js/dropzone.min.js')}}"></script>
<script src="{{asset('assets/js/sticky-sidebar.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.ajaxchimp.min.js')}}"></script>
<script src="{{asset('assets/js/form-validator.min.js')}}"></script>
<script src="{{asset('assets/js/contact-form-script.js')}}"></script>
<script src="{{asset('assets/js/wow.min.js')}}"></script>
<script src="{{asset('assets/js/main.js')}}"></script>
<script src="{{asset('/assets/js/datatable.js')}}"></script>
<script src="{{asset('assets/select2/dist/js/select2.min.js')}}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script>

    const proccessAlert =  $("#processing-alert")
    const activateAlert =  $("#activate-alert")

    $.ajaxSetup({
        headers:
            { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
    $('select[name=categories]').change(function() {
        const option = document.getElementById("categories").value;
        const url = '{{ url('categories') }}' +'/'+ option;

        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            success:function(data) {
                $('#artisan_skills').empty();
                $.each(data, function(key, value) {
                    $('#artisan_skills').append('<option value="'+ value.name +'">'+ value.name +'</option>');
                });
            }
        });
    });

    $.ajaxSetup({
        headers:
            { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
    //
    proccessAlert.css({ "display" : "none"})
    activateAlert.css({ "display" : "none"})
    $("#activate").click(function(event){
        event.preventDefault();
        var identities = $("input:checkbox:checked").map(function(){
            return this.value;
        }).toArray();
        if(identities.length == 0){
            alert("Kindly select at least one candidate to activate")
        }else{
            proccessAlert.css({ "display" : "block"})
            const url =  location.protocol+"//"+location.hostname+"/admin/secure/candidates/activate";
            $.ajax({
                type: "POST",
                data: {
                    identities: identities
                },
                url,
                success:function(data) {
                    if(data.msg == "success"){
                       proccessAlert.css({ "display" : "none"})
                        activateAlert.css({ "display" : "block"})

                    }

                },
                error: function (error){
                    console.log("error ", error)
                }
            });
        }
    })
    // // Echo.channel('home')
    // //     .listen('.my-event', (e) => {
    // //         console.log("test message", e.name)
    // //     })
    // $(document).ready(function() {
    //     $(document).on('click', '.pager li a', function (event) {
    //         event.preventDefault();
    //         var page = $(this).attr('href').split('page=')[1];
    //         var url = $(this).attr('href');
    //         getMoreUsers(url)
    //     });
    // });
    //
    // function getMoreUsers(url) {
    //     var search_term = $('#serach').val();
    //     const employer = $("#employer").val()
    //     const artisan = $("#artisan").val()
    //
    //     $.ajax({
    //         type: "GET",
    //         data: {
    //             search_item: search_term,
    //             employer,
    //             artisan
    //         },
    //         url,
    //         success:function(data) {
    //             $('tbody').html('');
    //             $('tbody').html(data);
    //         }
    //     });
    // }
    // Echo.private('broadcast-message')
    //     .listen('.chat-message', (data) => {
    //         if(sender_id == data.chat.receiver_id && receiver_id == data.chat.sender_id){
    //             let html = `
    //                     <div class="distant-user-chat">
    //                         ${data.chat.messages} <br />
    //                       <span style="font-size: 10px; color: grey; margin-top: .5rem">${ data.chat.timestamp}</span>
    //
    //                     </div>
    //                 `;
    //             $("#chat-container").append(html)
    //         }
    //         console.log("test message", data)
    //     })
    // $.ajaxSetup({
    //     headers:{
    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr("content")
    //     }
    // })
    //
    // $("#chat-form").submit(function (e){
    //     e.preventDefault()
    //     let message = $("#message").val();
    //     const getUserId = $(".user-list").attr('data-id');
    //     receiver_id = getUserId;
    //     $.ajax({
    //         url: "https://artisanoga.com/actions/message/send",
    //         type: "POST",
    //         data: {
    //             message,
    //             sender_id,
    //             receiver_id
    //         },
    //         success: function (res){
    //             $("#chat-container").append('')
    //             if(res.success){
    //                 console.log("current message", res.data)
    //                 $("#message").val("")
    //                 let html = ''
    //                 let chat = res.data.messages;
    //                 if(res.data.sender_id == sender_id){
    //
    //                     html = `
    //                     <div class="d-flex justify-content-end">
    //                         <div class="current-user-chat">
    //                             ${chat} <br />
    //                             <span style="font-size: 10px; color: grey; margin-top: .5rem">${ res.timestamp}</span>
    //                         </div>
    //                     </div>
    //                 `;
    //                 }else{
    //                     html = `
    //                     <div class="distant-user-chat">
    //                         ${chat}
    //                     </div>
    //                 `;
    //                 }
    //                 $("#chat-container").append(html)
    //                 scrollChat()
    //             }else{
    //
    //             }
    //         }
    //
    //     })
    // })
    //
    // function getChatMessages(){
    //
    //     $.ajax({
    //         url: "https://artisanoga.com/actions/message/get-chats",
    //         type: "GET",
    //         data: {
    //             sender_id,
    //             receiver_id
    //         },
    //         success: function (res){
    //             $("#chat-container").append('')
    //             if(res.success){
    //                 let chats = res.data
    //                 let html = ''
    //                 chats.map(chat => {
    //                     let addClass = ''
    //                     if(chat.sender_id == sender_id){
    //                         html += `
    //                             <div class="d-flex justify-content-end">
    //                                 <div class="current-user-chat">
    //                                     ${chat.messages}
    //                                 </div>
    //                             </div>
    //                         `
    //                     }else{
    //                         html += `
    //                             <div class="distant-user-chat">
    //                                 ${chat.messages}
    //                             </div>
    //                         `
    //                     }
    //                 })
    //                 $("#chat-container").append(html)
    //                 scrollChat()
    //             }else{
    //
    //             }
    //         }
    //
    //     })
    // }
    //
    // function scrollChat(){
    //     $("#chat-container").animate({
    //         scrollToTop: $("#chat-container").offset().top + $("#chat-container").scrollHeight
    //     }, 0)
    // }
    // $(document).ready(function (){
    //     $(".user-list").click(function (){
    //         var getUserId = $(this).attr("data-id");
    //         receiver_id = getUserId;
    //         getChatMessages()
    //         $(".content-right").css({"display": "block"})
    //     })
    // })
    // Echo.join('status-update')
    //     .here((users) => {
    //         users.map(user => {
    //             console.log("id ", user.id)
    //
    //             $(user.id).removeClass("offline-status")
    //             $(user.id).addClass("offline-status")
    //             $(user.id).text("online")
    //
    //         })
    //     })
    //     .joining((user) => {
    //         console.log(user.full_name + " joined")
    //         $("#" + user.id + "-status").removeClass("offline-status")
    //         $("#" + user.id + "-status").addClass("offline-status")
    //         $("#" + user.id + "-status").text("online")
    //     })
    //     .leaving((user) => {
    //         console.log(user.full_name + " left")
    //
    //         $("#" + user.id + "-status").removeClass("offline-status")
    //         $("#" + user.id + "-status").addClass("offline-status")
    //         $("#" + user.id + "-status").text("offline")
    //     })
    //     .listen('.user-status-update', (e) => {
    //         console.log("test message", e)
    //     })

    // $(document).ready(function(){
    //     const el = document.getElementById('select');
    //     $("#compensation").hide();
    //     $("#compensation2").hide();
    //     el.addEventListener('change', function handleChange(event) {
    //         if (event.target.value === 'salary') {
    //             $("#compensation").show();
    //             $("#compensation2").show();
    //         } else {
    //             $("#compensation").hide();
    //             $("#compensation2").hide();
    //         }
    //         //Your actions here
    //
    //     });
    // });
    $(document).ready( function () {
        $('#myTable').DataTable();
    } );

    // tinymce.init({
    //     selector: 'textarea',
    //     plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    //     toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    // });
    $(document).ready( function () {
        $('#myTable').DataTable();
    } );

    $(document).ready(function() {
        const addQuestion  = $('#addQuestionxzy');
        var wrapper = $('#wrapper');
        addQuestion.on("click", function () {

            // $('#hidden-wrapper-xyz').append().appendTo("#question-wrapper-xyz");
            $("#question-wrapper-xyz").append($("#hidden-wrapper-xyz").clone());

        })
    })
    $(function() {
        $('select[name=country]').change(function() {
            const option = document.getElementById("country").value;
            const url = '{{ url('country') }}' +'/'+ option;

            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success:function(data) {

                    $('select[name="states"]').empty();
                    $.each(data, function(key, value) {
                        $('select[name="states"]').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                    });
                }
            });
        });

    });
    $(document).ready(function() {
        $('.select2').select2();

        $('#startDatepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            orientation: 'bottom',
        });
        $('#endDatepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            orientation: 'bottom',
        });

    });
    $(document).on("click", "#search", function() {
        const startDate = $("#startDatepicker").val() + " 00:00:00";
        const endDate = $("#endDatepicker").val() + " 23:59:59";
        const url = '{{ url('admin/secure/agents') }}';
        const spinner = $("#spinner");
        spinner.css("display", "block")
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            }
        });
        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            data: {
                startDate,
                endDate
            },
            success:function(data) {
                // console.log("data is ", data)
                spinner.css("display", "none")

                $("#agents").empty().html(data.html)
            },
            error: function (error, textStatus, errorThrown) {
                console.log("Error is ", error);

            }
        });
    });

    let typingTimer; // Timer variable
    const typingDelay = 2000; // 10 seconds delay

    $(document).on("keyup", "#agent_search_item", function () {
        clearTimeout(typingTimer); // Clear previous timer

        typingTimer = setTimeout(function () {
            console.log("Including that on after 10 seconds");

            const search_item = $("#agent_search_item").val();
            console.log("Search item is:", search_item);
            const spinner = $("#spinner");
            spinner.css("display", "block")

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                }
            });

            const url = '{{ url('admin/secure/agents') }}';
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                data: { search_item },
                success: function (data) {
                    // console.log("data is ", data)
                    spinner.css("display", "none")

                    $("#agents").empty().html(data.html)
                },
                error: function (error) {
                    console.log("Error:", error);
                }
            });

        }, typingDelay); // Execute after 10 seconds
    });

</script>
</body>
</html>
