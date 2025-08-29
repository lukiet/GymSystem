<?php session_start();
error_reporting(0);
include  'include/config.php'; 
if (strlen($_SESSION['adminid']==0)) {
  header('location:logout.php');
  } else{
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="description" content="Vali is a">
   <title>Admin | user Registration Report</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>
  <body class="app sidebar-mini rtl">
    <!-- Navbar-->
   <?php include 'include/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>
    <main class="app-content">
     

    <div class="row">
        
        <div class="col-md-12">
          <div class="tile">
             <!---Success Message--->  
          
          <!---Error Message--->
                      <h3 class="tile-title">Registration Report</h3>
            <div class="tile-body">
              <form class="row" method="post">
               <div class="form-group col-md-6">
                  <label class="control-label">From Date</label>
                  <input class="form-control" type="date" name="fdate" id="fdate" placeholder="Enter From Date">
                </div>

                 <div class="form-group col-md-6">
                  <label class="control-label">To Date</label>
                  <input class="form-control" type="date" name="todate" id="todate" placeholder="Enter To Date">
                </div>
                <div class="form-group col-md-4 align-self-end">
                  <input type="Submit" name="Submit" id="Submit" class="btn btn-primary" value="Submit">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      </div>
      <?php
// if form submitted use date range, otherwise use server-side pagination
$params = [];
if(isset($_POST['Submit'])){
  $fdate = $_POST['fdate'];
  $tdate = $_POST['todate'];
  $sql = "SELECT id, fname, lname, email, mobile, password, state, city, address, create_date from tbluser where date(create_date) between :fdate and :tdate ORDER BY create_date DESC";
  $params = [':fdate'=>$fdate, ':tdate'=>$tdate];
  $usePagination = false;
} else {
  // server-side pagination
  $usePagination = true;
  $per_page = 20;
  $page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
  $offset = ($page - 1) * $per_page;
  // total count for pagination
  $countStmt = $dbh->prepare("SELECT COUNT(*) FROM tbluser");
  $countStmt->execute();
  $total = (int)$countStmt->fetchColumn();
  $sql = "SELECT id, fname, lname, email, mobile, password, state, city, address, create_date from tbluser ORDER BY create_date DESC LIMIT :limit OFFSET :offset";
  $params = [':limit' => $per_page, ':offset' => $offset];
}
?>
       <div class="row">
        <div class="col-md-12">
          <div class="tile">
            <div class="tile-body">
              <table class="table table-hover table-bordered" id="sampleTable">
                <thead>
                  <tr>
              <th>Sr.No</th>
              <th>Name</th>
              <th>email</th>
              <th>mobile</th>
              <th>state</th>
              <th>city</th>
       
        
                    
                  </tr>
                </thead>
                  <?php
                  $query= $dbh->prepare($sql);
                  if(!empty($params)){
                    foreach($params as $k=>$v) {
                      // bind integers for limit/offset
                      if(in_array($k, [':limit', ':offset'])) $query->bindValue($k, (int)$v, PDO::PARAM_INT);
                      else $query->bindValue($k,$v);
                    }
                  }
                  $query-> execute();
                  $results = $query -> fetchAll(PDO::FETCH_OBJ);
                  $cnt=1;
                  if($query -> rowCount() > 0)
                  {
                  foreach($results as $result)
                  {
                  ?>

                <tbody>
                  <tr>
                    <td><?php echo($cnt);?></td>
                    <td><?php echo htmlentities($result->fname);?> <?php echo htmlentities($result->lname);?></td>
                    <td><?php echo htmlentities($result->email);?></td>
                    <td><?php echo htmlentities($result->mobile);?></td>
                    <td><?php echo htmlentities($result->state);?></td>
                    <td><?php echo htmlentities($result->city);?></td>
                    
                     
                  </tr>
                    <?php  $cnt=$cnt+1; } } ?>
              
                </tbody>
              </table>
                <?php if(!empty($usePagination) && $usePagination === true): ?>
                  <nav aria-label="Page navigation">
                    <ul class="pagination">
                      <?php
                        $last = (int) ceil($total / $per_page);
                        $prev = max(1, $page - 1);
                        $next = min($last, $page + 1);
                      ?>
                      <li class="page-item <?php echo $page<=1? 'disabled':''?>"><a class="page-link" href="?page=<?php echo $prev; ?>">&laquo; Prev</a></li>
                      <li class="page-item disabled"><span class="page-link">Page <?php echo $page;?> of <?php echo $last;?></span></li>
                      <li class="page-item <?php echo $page>=$last? 'disabled':''?>"><a class="page-link" href="?page=<?php echo $next; ?>">Next &raquo;</a></li>
                    </ul>
                  </nav>
                <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      
    </main>
    <!-- Essential javascripts for application to work-->
     <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/plugins/pace.min.js"></script>
    <script type="text/javascript" src="js/plugins/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="js/plugins/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript">$('#sampleTable').DataTable();</script>
  </body>
</html>
<?php } ?>