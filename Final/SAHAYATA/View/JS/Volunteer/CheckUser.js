function CheckUser()
{
    let username = document.getElementById("username").value;
    let response = document.getElementById("userresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(document.getElementById("username").value != username) return;
        if(this.readyState==4 && this.status==200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState ==4)
        {
            response.innerHTML = "Username Check Failed";
        }
    }
    xhttp.open("POST", "../../../Controller/Volunteer/VolunteerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username="+encodeURIComponent(username));
}
