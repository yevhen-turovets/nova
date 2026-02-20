<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Broadcast Message</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>

    <h1>Send a Broadcast Message</h1>
    <form id="broadcast-form">
        <label for="channel">Select Channel:</label>
        <select id="channel" name="channel" required>
            <?php foreach ($orders as $order) { ?>
                <option
                    value="<?php echo $order->id; ?>"
                    data-customer-id="<?php echo $order->customer->id; ?>">
                    <?php echo $order->customer->first_name . ' ' . $order->customer->last_name; ?>:
                    <?php echo "Order ID: " . $order->id; ?>
                </option>
            <?php } ?>
        </select>
        <br><br>

        <label for="message">Enter your message:</label>
        <textarea id="message" name="message" rows="4" cols="50" required></textarea>
        <br><br>

        <!-- Hidden fields for order_id, customer_id, and seller_id -->
        <input type="hidden" id="order_id" name="order_id">
        <input type="hidden" id="customer_id" name="customer_id">
        <input type="hidden" id="seller_id" name="seller_id" value="12">

        <button type="submit">Send Message</button>
    </form>

    <div id="response"></div>

    <script>
        document.getElementById('broadcast-form').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get the selected channel (order_id), message, and associated customer_id
            const order_id = document.getElementById('channel').value;
            const customer_id = document.getElementById('channel').selectedOptions[0].dataset.customerId;
            const message = document.getElementById('message').value;
            const seller_id = document.getElementById('seller_id').value;

            // Send a POST request to your Laravel backend to send the message
            axios.post('/api/message/send-message', {
                order_id: order_id,
                customer_id: customer_id,
                seller_id: seller_id,
                content: message
            })
            .then(function (response) {
                document.getElementById('response').innerText = 'Message Sent!';
            })
            .catch(function (error) {
                document.getElementById('response').innerText = 'Error sending message.';
            });
        });
    </script>

</body>
</html>
