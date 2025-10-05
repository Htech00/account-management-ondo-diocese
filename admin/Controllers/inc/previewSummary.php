<?php 
	 require_once('../classes/main_class.php'); 
	 $day = $_POST['day'];
	 $month = $_POST['month'];
	 $year = $_POST['year'];
	 $date = $main->clean($year."-".$month."-".$day);
		$sql = "SELECT * FROM `income_category_amount_entry` WHERE DATE(date_added)='".$date."'";
		$query = $main->query($sql);
		$count = $main->num_rows($query);
		$output= "
			<caption>Daily Income Availbale For &nbsp;<span class='badge'>".$date."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>#</th>
					<th>Category</th>
                    <th>Sub Categories</th>
					<th>Date</th>
					<th>Amount</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No Income Available.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $main->fetch_array($query)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['amount']."</td>
							<td>
							<button class='btn btn-warning btn-sm' title='Edit Daily Income' data-toggle='modal' data-target='#editmodal-".$row['id']."'><i class='fa fa-edit'></i></button>
							<button class='btn btn-danger btn-sm' title='Delete Daily Income' onClick='delDailyIncome(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
								&nbsp;
							 </td>
						</tr>\n";
						$i++;
						$_SESSION['date']=$date;
						?>
                        <!-- Modal -->
                        <div class="modal fade" id="editmodal-<?php echo $row['id']?>" tabindex="-1" role="dialog" aria-labelledby="editmodalLabel-<?php echo $row['id']?>" aria-hidden="true">
                        	<div class="modal-dialog">
                        		<div class="modal-content">
                        			<div class="modal-header">
                        				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        					&times;
                        				</button>
                        				<h4 class="modal-title" id="editmodal-<?php echo $row['id']?>">
                        					<i class="fa fa-edit"></i>&nbsp; <strong>EDIT Daily Income Categories Amount</strong>
                                       	</h4>
                                    </div>
                               		<div class="modal-body" style="font-size:17px;">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-lg-12" style="padding-top:2%;">
                                            	<div class="col-md-3">
                                                	<?php echo $row['sub_categories'] ?>
                                                </div>
                                                <div class="col-md-8">
                                                	<input type="text" class="form-control" value="<?php echo $row['amount'] ?>" id="amount-<?php echo $row['id']?>" />
                                                </div>   
                                            </div>
                                	</div>
                                    <div id="msg"></div>
                                <div class="modal-footer">
                                	<button type="button" onclick="updateDailyIncome(<?php echo $row['id']?>)" class="btn btn-primary" id="updateDailyIncomeBtn-<?php echo $row['id']?>">Update</button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                           	</div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal -->
                    </div>
                   <?php
				}
				echo $output;
			}
	
?>