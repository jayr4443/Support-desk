<?php include 'frontend/components/header.php'; ?>

<!-- Main Content -->
<main class="content" id="content">

    <!-- Page Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0" style="color: white;">Dashboard Overview</h3>
    </div>
    <!-- 📅 Dashboard Date Filter Section -->
    <div class="card shadow-sm mt-4 mb-4 p-3 border-0" style="border-radius: 10px;">
        <div class="row g-3 align-items-end">
            <!-- From Date -->
            <div class="col-md-4">
                <label for="fromDate" class="form-label fw-bold text-secondary">
                    <i class="bi bi-calendar-date me-1 text-primary"></i> From Date
                </label>
                <input type="date" id="fromDate" class="form-control" max="<?= date('Y-m-d')?>"/>
            </div>

            <!-- To Date -->
            <div class="col-md-4">
                <label for="toDate" class="form-label fw-bold text-secondary">
                    <i class="bi bi-calendar-date me-1 text-primary"></i> To Date
                </label>
                <input type="date" id="toDate" class="form-control" max="<?= date('Y-m-d')?>"/>
            </div>

            <!-- Buttons -->
            <div class="col-md-4 d-flex gap-2">
                <button id="filterBtn" class="btn btn-primary fw-bold flex-fill">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
                <button id="exportExcelBtn" class="btn btn-success fw-bold flex-fill d-none">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Excel
                </button>
            </div>
        </div>
    </div>

    <!-- 📊 Dashboard Tabs -->
    <div class="container-fluid mt-4">
        <ul class="nav nav-tabs" id="dashboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats"
                    type="button" role="tab">Stats</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="priority-tab" data-bs-toggle="tab" data-bs-target="#priority"
                    type="button" role="tab">Priority</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="charts-tab" data-bs-toggle="tab" data-bs-target="#charts"
                    type="button" role="tab">Charts</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly"
                    type="button" role="tab">Monthly Graph</button>
            </li>
        </ul>

        <div class="tab-content mt-3" id="dashboardTabsContent">
            <!-- ✅ Stats Tab -->
            <div class="tab-pane fade show active" id="stats" role="tabpanel" aria-labelledby="stats-tab">
                <div class="row g-4">
                    <div class="col-md-2 col-sm-6 btn_total_tickets" href="http://127.0.0.1/it-ticketing/structure.php?page=tickets.view">
                        <div class="card shadow p-3 text-center clickable cursor-pointer">
                            <h6>Total Tickets</h6>
                            <h3 id="totalTickets">120</h3>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 btn_open_tickets">
                        <div class="card shadow p-3 text-center clickable cursor-pointer">
                            <h6>Open Tickets</h6>
                            <h3 id="openTickets" class="text-danger fw-bold">45</h3>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 btn_inprogress_tickets">
                        <div class="card shadow p-3 text-center clickable cursor-pointer">
                            <h6>In Progress</h6>
                            <h3 id="inProgressTickets" class="text-primary fw-bold">15</h3>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 btn_pending_tickets">
                        <div class="card shadow p-3 text-center clickable cursor-pointer">
                            <h6>Pending Tickets</h6>
                            <h3 id="pendingTickets" class="text-secondary fw-bold">20</h3>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 btn_resolved_tickets">
                        <div class="card shadow p-3 text-center clickable cursor-pointer">
                            <h6>Resolved Tickets</h6>
                            <h3 id="resolvedTickets" class="text-success fw-bold">60</h3>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 btn_overdue_tickets">
                        <div class="card shadow p-3 text-center clickable cursor-pointer">
                            <h6>Over Due</h6>
                            <h3 id="overDue" class="text-danger fw-bold">30</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Priority Tab -->
            <div class="tab-pane fade" id="priority" role="tabpanel" aria-labelledby="priority-tab">
                <div class="row g-3">
                    <!-- <div class="col-md-3">
                        <div class="card text-white bg-danger shadow text-center clickable cursor-pointer">
                            <div class="card-body">
                                <h6>Critical Priority</h6>
                                <h3 id="criticalPriority">5</h3>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-md-4">
                        <div class="card text-white bg-danger shadow text-center clickable cursor-pointer">
                            <div class="card-body">
                                <h6>High Priority</h6>
                                <h3 id="highPriority">25</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white clickable cursor-pointer"
                            style="background-color:#3B82F6; box-shadow:0 4px 20px rgba(59,130,246,0.4); text-align:center;">
                            <div class="card-body">
                                <h6>Medium Priority</h6>
                                <h3 id="mediumPriority">40</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-warning shadow text-center clickable cursor-pointer">
                            <div class="card-body">
                                <h6>Low Priority</h6>
                                <h3 id="lowPriority">55</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Tab -->
            <div class="tab-pane fade" id="charts" role="tabpanel" aria-labelledby="charts-tab">
                <div class="row g-4">
                    <div class="col-lg-6 col-md-12">
                        <div class="card shadow p-3">
                            <h6>Tickets by Support</h6>
                            <canvas id="supportTechChart"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="card shadow p-3">
                            <h6>Tickets by Department</h6>
                            <canvas id="departmentChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-3">
                    <div class="col-lg-4 col-md-12">
                        <div class="card shadow p-3">
                            <h6>Tickets by Employee</h6>
                            <canvas id="employeeTicketChart"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="card shadow p-3">
                            <h6>Type of support</h6>
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="card shadow p-3">
                            <h6>Issue type</h6>
                            <canvas id="contentChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Graph Tab -->
            <div class="tab-pane fade" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-12 col-md-12">
                        <div class="card shadow p-3">
                            <h6>Monthly Support Graph</h6>
                            <div class="chart-container" style="position: relative; height:350px; width:100%;">
                                <canvas id="monthlySupportChart" style="height: 350px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<script>
    document.querySelectorAll('.card.clickable').forEach(card => {
        card.addEventListener('click', () => {
            window.location.href =
                'http://127.0.0.1/it-ticketing/structure.php?page=tickets.view';
        });
    });
</script>


<?php include 'frontend/components/footer.php'; ?>