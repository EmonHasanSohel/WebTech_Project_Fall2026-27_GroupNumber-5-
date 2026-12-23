function CheckRequest()
{
    let response = document.getElementById("requestresponse");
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
    xhttp.open("POST", "../../../Controller/Victim/RequestTrackingController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkRequest=1");
}
