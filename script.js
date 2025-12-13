document.getElementById('bookingForm').addEventListener('submit', function(e){
  e.preventDefault();

  const formData = new FormData(this);

  fetch('booking.php',{
    method:'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if(data.success){
      // Booking saved, now trigger Stripe checkout
      fetch('payment.php',{
        method:'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'booking_id='+data.id
      })
      .then(res => res.json())
      .then(session => {
        const stripe = Stripe('pk_test_YOUR_PUBLISHABLE_KEY'); // Replace with your Stripe Publishable Key
        stripe.redirectToCheckout({ sessionId: session.id });
      });
    } else {
      alert('Booking failed!');
    }
  })
  .catch(err => alert('Error: '+err));
});
