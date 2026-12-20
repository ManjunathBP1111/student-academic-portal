
$(document).ready(function() {

    $("#applicationForm").submit(function(event) {

        let cgpa = parseFloat($("input[name='cgpa']").val());

        if (isNaN(cgpa) || cgpa < 0 || cgpa > 10) {
            alert("Please enter a valid CGPA between 0 and 10.");
            event.preventDefault();
            return;
        }

        alert("Application submitted successfully!");

    });

});
