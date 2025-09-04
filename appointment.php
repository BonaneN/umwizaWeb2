<?php include 'header.php'; ?>

<main>
    <section class="appointment">
        <div class="container">
            <h2>Book an Appointment 💅</h2>
            <form action="backend/process_appointment.php" method="post">
                <div class="form-group">
                    <label for="name">Your Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="service">Service:</label>
                    <select id="service" name="service" required>
                        <option value="">--Select a Service--</option>
                        <option value="Makeup Application">Makeup Application</option>
                        <option value="Skincare Consultation">Skincare Consultation</option>
                        <option value="Bridal Makeup">Bridal Makeup</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="form-group">
                    <label for="time">Time:</label>
                    <input type="time" id="time" name="time" required>
                </div>
                <button type="submit">Book Now</button>
            </form>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>