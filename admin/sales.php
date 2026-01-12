<?php include 'header.php'; ?>
<body>
<?php include 'sidebar.php'; ?>
<div class="page">
    <?php include 'top_nav.php'; ?>

    <div class="breadcrumb-holder">
        <div class="container-fluid">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="sales.php">Sales</a></li>
            </ul>
        </div>
    </div>

    <section>
        <div class="container-fluid">
            <header> 
                <h1 class="h3 display">Sales</h1>
            </header>
        </div>
    </section>

    <section class="dashboard-header section-padding">
        <div class="row">
            <div class="col-lg-12">
                <div class="card" style="margin-top: 5px">
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Start Date</label>
                                    <input type="date" name="start" id="start" class="form-control" value="<?php echo $_POST['start'] ?? ''; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label>End Date</label>
                                    <input type="date" name="end" id="end" class="form-control" value="<?php echo $_POST['end'] ?? ''; ?>">
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button class="btn btn-block btn-primary" name="fetch" type="submit">Fetch</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    include 'dbcon.php';

    if(isset($_POST['fetch'])){
        $start = $_POST['start'] ?? '';
        $end   = $_POST['end'] ?? '';

        // Fetch all active branches
        $branches_query = mysqli_query($conn,"SELECT branch_id, branch_name FROM tbl_branch WHERE status='Active'");
        $sales_data = [];
    ?>
    
    <section class="dashboard-header section-padding">
        <div class="row">
            <div class="col-lg-12">
                <div class="card" style="margin-top: 5px">
                    <div class="card-body">

                        <div id="container" style="min-width: 310px; height: 400px; margin: 0 auto"></div> 

                        <table id="datatable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Branch</th>
                                    <th>Total Sales</th>
                                </tr>  
                            </thead>
                            <tbody> 
                                <?php
                                while($branch = mysqli_fetch_assoc($branches_query)){
                                    $branch_id = $branch['branch_id'];
                                    
                                    $query = "
                                        SELECT SUM(CAST(total AS DECIMAL(10,2))) as total_sales
                                        FROM tbl_paymenthead
                                        WHERE branch_id='$branch_id'
                                          AND status='Sales'
                                    ";
                                    
                                    if($start != '' && $end != ''){
                                        $query .= " AND receive_date >= '$start' AND receive_date <= '$end'";
                                    }

                                    $result = mysqli_query($conn, $query);
                                    $row = mysqli_fetch_assoc($result);
                                    $total_sales = $row['total_sales'] ?? 0;

                                    $sales_data[] = ['branch' => $branch['branch_name'], 'total' => (float)$total_sales];
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($branch['branch_name']); ?></td>
                                    <td><?php echo number_format($total_sales, 2); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <input type="hidden" name="year" id="year" value="<?php echo date('Y'); ?>">

    <?php } ?>

    <?php include 'footer.php'; ?>
</div>

<script src="../highcharts/code/highcharts.js"></script>
<script src="../highcharts/code/modules/data.js"></script>
<script src="../highcharts/code/modules/exporting.js"></script>
<script src="../highcharts/code/modules/export-data.js"></script>
<?php include 'script.php'; ?>

<script type="text/javascript">
$(document).ready(function(){
    $("table").dataTable({
        "order":[[1,"asc"]]
    });

    <?php if(!empty($sales_data)): ?>
        Highcharts.chart('container', {
            chart: { type: 'column' },
            title: { text: 'GT Wine Range Date Sales Report' },
            xAxis: {
                categories: [
                    <?php foreach($sales_data as $s){ echo "'".addslashes($s['branch'])."',"; } ?>
                ],
                crosshair: true
            },
            yAxis: {
                min: 0,
                title: { text: 'Sales (₱)' }
            },
            tooltip: {
                headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                    '<td style="padding:0"><b>₱{point.y:.2f}</b></td></tr>',
                footerFormat: '</table>',
                shared: true,
                useHTML: true
            },
            series: [{
                name: 'Total Sales',
                data: [
                    <?php foreach($sales_data as $s){ echo $s['total'].','; } ?>
                ]
            }]
        });
    <?php endif; ?>
});
</script>
</body>
</html>
