// js/details.js — "Show more" button on event.php
// Owner: Lama (لمى)

// Shows or hides the full event description when the button is clicked
function toggleDetails() {
    const box = document.querySelector("#moreDetails");
    const button = document.querySelector("#showMoreBtn");

    if (box.style.display == "block") {
        box.style.display = "none";
        button.textContent = "Show more";
    } else {
        box.style.display = "block";
        button.textContent = "Show less";
    }
}
