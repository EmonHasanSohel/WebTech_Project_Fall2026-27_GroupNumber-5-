function CheckDelivery()
{
    let response = document.getElementById("deliveryresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState==4 && this.status==200)
        {
            response.innerHTML = this.responseText;
            document.getElementById("refreshmessage").innerHTML = "Tracking updated";
        }
        else if(this.readyState==4)
        {
            document.getElementById("refreshmessage").innerHTML = "Refresh failed. Please log in again.";
        }
    }
    xhttp.open("POST", "../../../Controller/Volunteer/VolunteerDashboardController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkDelivery=1");
}
