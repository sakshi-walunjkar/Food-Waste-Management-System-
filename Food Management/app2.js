// script.js
document.addEventListener('DOMContentLoaded', function() {
    // Define food items
    var foodItems = [
        'Rice',
        'Bread',
        'Vegetables',
        'Fruits',
        'Canned Food',
        'Others'
    ];

    // Populate dropdown list options
    var foodItemSelect = document.getElementById('foodItem');
    foodItems.forEach(function(item) {
        var option = document.createElement('option');
        option.text = item;
        option.value = item;
        foodItemSelect.add(option);
    });

    // Add animation when the form is submitted
    document.getElementById('donationForm').addEventListener('submit', function(event) {
        event.preventDefault();

        // Get form values
        var foodItem = document.getElementById('foodItem').value;
        var quantity = document.getElementById('quantity').value;

        // Prepare donation object
        var donation = {
            foodItem: foodItem,
            quantity: quantity
        };

        // Here you can send the donation data to the server or perform any other actions
        console.log('Donation:', donation);

        // Optional: Show a confirmation message
        alert('Thank you for your donation!');
        
        // Optional: Reset form fields
        document.getElementById('donationForm').reset();
    });
});
