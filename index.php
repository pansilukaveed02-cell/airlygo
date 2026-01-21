<!DOCTYPE html>
<html>
<head>
    <title>AirlyGo - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .carousel-item img { height: 400px; object-fit: cover; }
        .footer { background: #222; color: white; padding: 20px; text-align: center; margin-top: 50px; }
        .whatsapp-btn { position: fixed; bottom: 20px; right: 20px; background: #25d366; color: white; padding: 15px; border-radius: 50px; text-decoration: none; }
    </style>
</head>
<body>

<div id="slider" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active"><img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1200" class="d-block w-100"></div>
        <div class="carousel-item"><img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1200" class="d-block w-100"></div>
    </div>
</div>

<div class="container mt-5">
    <h2 class="text-center">Hotel Booking</h2>
    <div class="row g-3 justify-content-center">
        <div class="col-md-3">
            <select id="hotel" class="form-select">
                <option value="Grand Hotel">Grand Hotel</option>
                <option value="Cinnamon Lakeside">Cinnamon Lakeside</option>
            </select>
        </div>
        <div class="col-md-3"><input type="date" id="date" class="form-control"></div>
        <div class="col-md-2"><button onclick="saveData()" class="btn btn-primary w-100">Book Now</button></div>
    </div>
    <div id="msg" class="text-center mt-3"></div>
</div>

<div class="container text-center mt-5">
    <a href="ඔයාගේ_ගූගල්_ෆෝම්_ලින්ක්_එක" class="btn btn-danger">Book Flight Tickets</a>
</div>

<div class="footer">
    <p>Contact: airlygo@gmail.com | Phone: 0712345678</p>
    <a href="mailto:airlygo@gmail.com" class="btn btn-sm btn-outline-light">Email Us</a>
</div>

<a href="https://wa.me/94712345678" class="whatsapp-btn" target="_blank">WhatsApp Chat</a>

<script>
function saveData() {
    let hotel = document.getElementById('hotel').value;
    let date = document.getElementById('date').value;

    if(!date) { alert("Please pick a date!"); return; }

    // JSON array එකක් හදනවා
    let myData = [{ "hotel_name": hotel, "booking_date": date }];

    fetch('save.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(myData)
    })
    .then(res => res.text())
    .then(data => { document.getElementById('msg').innerHTML = "Success! Data Saved."; });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>