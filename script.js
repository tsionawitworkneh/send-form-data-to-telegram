document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const btn = document.getElementById('btn');
    const status = document.getElementById('status');
    const formData = new FormData(this);

    btn.disabled = true;
    status.innerText = "Sending...";

    try {
        const response = await fetch('send.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.ok) {
            status.innerText = "✅ Success! Check Telegram.";
            this.reset();
        } else {
            status.innerText = "❌ Error: " + result.error;
        }
    } catch (err) {
        status.innerText = "❌ Connection failed.";
    } finally {
        btn.disabled = false;
    }
});