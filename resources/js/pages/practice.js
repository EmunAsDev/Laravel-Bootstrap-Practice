// const title = document.getElementById('title');
// const message = document.getElementById('message');
// const button = document.getElementById('changeText');

// button.addEventListener('click', function(){
//     message.textContent = 'I am learning JavaScript!';
//     title.textContent = 'Welcome to Laravel';
//     //change button text Clicked!
//     button.textContent = 'Clicked!';
// })


// const button = document.getElementById('myButton');

// button.addEventListener('click', function() {

//     // Change button to loading state
//     button.disabled = true;

//     button.classList.remove('btn-primary');
//     button.classList.add('btn-secondary');

//     button.innerHTML = `
//         <span class="spinner-border spinner-border-sm me-2"></span>
//         Processing...
//     `;

//     // Wait for 2 seconds
//     setTimeout(function() {

//         // Change button to success state
//         button.classList.remove('btn-secondary');
//         button.classList.add('btn-success');

//         button.textContent = 'Button Clicked!';
//         button.disabled = false;

//     }, 2000);

// });

// button.addEventListener('click', function() {
//     button.classList.toggle('btn-success');
// });

//Counter Example JS
const counter = document.getElementById('setCounter');
const incrementButton = document.getElementById('incrementButton');
const decrementButton = document.getElementById('decrementButton');
const resetButton = document.getElementById('resetButton');

let currentValue = 0;

function updateCounterColor(){
    counter.textContent = currentValue;

    if (currentValue === 0) {
        counter.classList.remove('text-success', 'text-danger');
        return;
    }

    const isEven = currentValue % 2 === 0;

    counter.classList.toggle('text-success', isEven);
    counter.classList.toggle('text-danger', !isEven);
}

incrementButton.addEventListener('click', function() {

    currentValue++;
    updateCounterColor();
});

decrementButton.addEventListener('click', function() {

    if (currentValue > 0) {
        currentValue--;
        updateCounterColor();
    }else{
        alert('Counter cannot go below 0');
    }
});

resetButton.addEventListener('click', function() {
    currentValue = 0;
    updateCounterColor();
});

updateCounterColor();
