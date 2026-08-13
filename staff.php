<?php
include 'header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Staff Dashboard</h1>
        <p>Welcome to the Beauty Lounge Staff Management Panel.</p>
    </div>
</section>

<section class="dashboard-section">

    <div class="container">

        <!-- Dashboard Cards -->

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h2>25</h2>
                <p>Total Appointments</p>
            </div>

            <div class="dashboard-card">
                <h2>18</h2>
                <p>Confirmed</p>
            </div>

            <div class="dashboard-card">
                <h2>5</h2>
                <p>Pending</p>
            </div>

            <div class="dashboard-card">
                <h2>2</h2>
                <p>Completed Today</p>
            </div>

        </div>

        <!-- Appointment Table -->

        <div class="appointment-list">

            <h2>Today's Appointments</h2>

            <table>

                <thead>

                    <tr>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Stylist</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>Tiffany Akinyi</td>
                        <td>Braiding</td>
                        <td>Grace Wanjiku</td>
                        <td>20/07/2026</td>
                        <td>10:00 AM</td>
                        <td><span class="confirmed">Confirmed</span></td>
                    </tr>

                    <tr>
                        <td>Jane Mwangi</td>
                        <td>Hair Treatment</td>
                        <td>Mary Achieng</td>
                        <td>20/07/2026</td>
                        <td>2:00 PM</td>
                        <td><span class="pending">Pending</span></td>
                    </tr>

                    <tr>
                        <td>Faith Njeri</td>
                        <td>Hair Coloring</td>
                        <td>Brenda Atieno</td>
                        <td>20/07/2026</td>
                        <td>4:00 PM</td>
                        <td><span class="completed">Completed</span></td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</section>

<?php include 'footer.php'; ?>