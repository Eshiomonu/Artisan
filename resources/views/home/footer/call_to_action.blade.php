<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
    var footerDialogModal = document.getElementById("footerDialogModal");


    // When the user clicks the button, open the modal
    footerDialogModal.onclick = function() {
        modal.style.display = "block";
    }

    // When the user clicks anywhere outside the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
            footerDialogModal.style.display = "none";
        }
    }
</script>
