function CheckEmail()
{
    let email = document.getElementById("email").value;
    let response = document.getElementById("emailresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(document.getElementById("email").value != email) return;
        if(this.readyState==4 && this.status==200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState ==4)
        {
            response.innerHTML = "Email Check Failed";
        }
    }
    xhttp.open("POST", "../../../Controller/Volunteer/VolunteerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email="+encodeURIComponent(email));
}
