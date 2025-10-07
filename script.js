document.getElementById("bookingForm").addEventListener("submit", function(e){
    const msg = document.getElementById("formMsg");
    msg.textContent = "Submitting...";
    msg.style.color = "blue";
});
