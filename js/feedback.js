document.addEventListener("DOMContentLoaded", () => {

    const feedbackButtons = document.querySelectorAll('.wpqf-feedback-button');

    feedbackButtons.forEach(btn => {
        if (btn.dataset.feedback === "neutral") {
            btn.classList.add("selected");
        }
    })

    let selectedFeedback = "neutral";


    feedbackButtons.forEach(eachBtn => {

        eachBtn.addEventListener("click", () => {
            feedbackButtons.forEach(btn => btn.classList.remove("selected"));
            eachBtn.classList.add("selected");
            selectedFeedback = eachBtn.dataset.feedback;
        })
    })


    document.getElementById('wpqf-feedback-form').addEventListener("submit", submitFeedback)

    function submitFeedback(event) {
        event.preventDefault();

        const feedbackMessage = document.querySelector(".wpqf-textarea").value;


        fetch(dataObject.rest_url, {
            method: 'POST',
            headers: {
                'Content-type': 'application/json',
                'X-WP-Nonce': dataObject.nonce
            },
            body: JSON.stringify({
                type: selectedFeedback,
                message: feedbackMessage
            })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error("Server error: " + response.status);
                }
                return response.json();
            })
            .then(data => {
                document.querySelector(".feedback-success").style.display = "block";

                setInterval(() => {
                    document.querySelector(".feedback-success").style.display = "none";
                }, 5000);

                document.querySelector(".wpqf-textarea").value = "";

                feedbackButtons.forEach(btn => {
                    if (btn.dataset.feedback === "neutral") {
                        btn.classList.add("selected");
                    }
                })

                selectedFeedback = "neutral";


            })
            .catch(error => {
                console.error("Caught error:", error);
                alert("Something went wrong: " + error.message);
            })




    }




});