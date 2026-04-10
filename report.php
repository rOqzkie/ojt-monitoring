<?php 
//$dstart = isset($_GET['dstart']) ? $_GET['dstart'] : date("Y-m-d", strtotime(date("Y-m-d")." -1 week"));
$dstart = isset($_GET['dstart']) ? $_GET['dstart'] : date("Y-m-d", strtotime(date("Y-m-d")));
$dend = isset($_GET['dend']) ? $_GET['dend'] : date("Y-m-d", strtotime(date("Y-m-d")));
$rid = isset($_GET['aid']) ? $_GET['aid'] : 0;
?>
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title"><b>Report</b></h3>
		<div class="card-tools">
			
		</div>
	</div>
	<div class="card-body">
		<div class="container-fluid">
        <form action="" id="filter">
            <div class="d-flex  h-100 d-flex align-items-end">
                <div class="form-group col-3">
                    <label for="start" class="control-label">Date Start</label>
                    <input type="date" name="start" id="start" value="<?php echo $dstart ?>" class="form-control">
                </div>
                <div class="form-group col-3">
                    <label for="end" class="control-label">Date End</label>
                    <input type="date" name="end" id="end" value="<?php echo $dend ?>" class="form-control">
                </div>
                <div class="form-group col-3">
                    <label for="aid" class="control-label">Name of Program</label>
                    <select class="custom-select select2" name="aid" id="aid">
                        <option value="0" <?php echo $rid ==  0 ? "selected" : "" ?>>All</option>
                        <?php 
                        $aqry = $conn->query("SELECT * FROM `designation_list` order by designation asc");
                        while($row= $aqry->fetch_assoc()):
                        ?>
                        <option value="<?php echo $row['id'] ?>" <?php echo $rid ==  $row['id']  ? "selected" : "" ?>><?php echo $row['designation'] ?></option>

                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group col-3">
                    <button class="btn btn-flat btn-primary"><span class="fas fa-filter"></span>  Filter</button>
                    <button type="button" id="print_now" class="btn btn-flat btn-success"><span class="fas fa-print"></span>  Print</button>
                </div>
            </div>
        </form>
        <div class="container-fluid" id="print_out">
			<table class="table table-bordered table-stripped" id="report-table">
				<colgroup>
					<col width="5%">
					<col width="20%">
					<col width="20%">
					<col width="20%">
				</colgroup>
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Name</th>
                        <th>Email Address</th>
						<th>Program</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$i = 1;
                        $where = "";
                        $rname = "";
                        if($rid > 0){
                            $where = " and a.id = '{$rid}'";
                        }
                        //$user = $conn->query("SELECT s.*,o.name as office, c.name as curriculum,CONCAT(lastname,', ',firstname,' ',middlename) as fullname FROM student_list s inner join department_list d on s.department_id = d.id inner join curriculum_list c on s.curriculum_id = c.id where s.id ='{$_GET['id']}'");
						$qry = $conn->query("SELECT s.*,p.name as program, a.name from `employee_list` s inner join `designation_list` a on a.id = s.designation_id where ((date(schedule_from) BETWEEN '{$dstart}' and '{$dend}' ) OR (date(schedule_to) BETWEEN '{$dstart}' and '{$dend}' )) {$where} order by unix_timestamp(schedule_from) asc, unix_timestamp(schedule_to) asc ");
						while($row = $qry->fetch_assoc()):
                            if($rid > 0){
                                $rname = $row['designation'];
                            }
					?>
						<tr>
							<td class="text-center"><?php echo $i++; ?></td>
							<!--
							<td>
                                <p class="m-0">
                                    <small><b>Start:</b> <?php echo date("M d, Y h:i A",strtotime($row['schedule_from'])) ?></small><br>
                                    <small><b>End:</b> <?php echo date("M d, Y h:i A",strtotime($row['schedule_to'])) ?></small>
                                </p>
                            </td>
                            -->
                            <td ><?php echo $row['name'] ?></td>
							<td ><?php echo $row['email'] ?></td>
							<!--<td ><?php echo ucwords($row['location']) ?></td>-->
							<td ><?php echo $row['designation'] ?></td>
							</td>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
		</div>
	</div>
</div>
<script>
    window.DT_INIT = function(){
        $('#report-table').dataTable({
            "lengthMenu":[ [ 50, 100, -1], [ 50, 100, "All"]],
            "oreder": [[0,"asc"]]
        })
    }
    $(function(){
        $('#filter').submit(function(e){
            e.preventDefault()
            var dstart = $('[name="start"]').val()
            var dend = $('[name="end"]').val()
            var aid = $('[name="aid"]').val()
            location.href = "?page=report&dstart="+dstart+"&dend="+dend+"&aid="+aid;
        })
        $('.select2').select2()
        DT_INIT()
        // console.log($.fn.DataTable.isDataTable( '#report-table' ))
        $('#print_now').click(function(){
            start_loader()
            if($.fn.DataTable.isDataTable( '#report-table' ) == true){
                $('#report-table').DataTable().destroy()
            }
            var _h = $('head').clone()
            var _p = $('#print_out').clone()
            var _el = $('<div>')
                _el.append(_h)
                _el.append("<style>html, body, .wrapper {  min-height: inherit !important; }</style>")
                _el.append("<h1 class='image-center'></h1>")
                _el.append("<h2 class='text-center'>North Eastern Mindanao State University</h2>")
                _el.append("<h3 class='text-center'>formerly Surigao del Sur State University</h3>")
                _el.append("<h4 class='text-center'>Schedule of Event|Activities Report</h4>")
                if('<?php echo $dstart ?>' == '<?php echo $dend ?>')
                    _el.append("<p class='text-center m-0'>Date: <?php echo date("F d, Y", strtotime($dstart)) ?></p>");
                else
                    _el.append("<p class='text-center m-0'>Date: <?php echo date("F d, Y", strtotime($dstart)) ?> - <?php echo date("F d, Y", strtotime($dend)) ?></p>");
                if('<?php echo $rid ?>' > 0)
                _el.append("<p class='text-center m-0'>For: <?php echo $rname ?></p>");
                _el.append("<hr/>")
                _el.append(_p)
            var nw = window.open("","_blank","width=5000,heigth=5000,top=0,left=0")
                nw.document.write(_el.html())
                nw.document.close()
                setTimeout(() => {
                nw.print()
                    setTimeout(() => {
                        nw.close()
                        DT_INIT()
                        end_loader()
                    }, 200);
                }, 500);
        })
    })
</script>