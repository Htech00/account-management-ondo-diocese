<?php 
require_once('main_class.php');
class AdminClass extends main{
	public function getCategories(){
		$fecth_row = $this->allfromdbtbl('income_categories');
		$count = $this->countrows('income_categories');
		if($count==0){
				echo $output='<option value="No Categories Yet">No Categories Yet</option>';
			}else{
				while ($row = $this->fetch_array($fecth_row)) {
					echo 
					'<option value='.$row["id"].'>'.$row["categories_item"].'</option>';
				}
			}
	}
	
	public function getExpenditureCategories(){
		$fecth_row = $this->allfromdbtbl('expenditure_categories');
		$count = $this->countrows('expenditure_categories');
		if($count==0){
				echo $output='<option value="No Categories Yet">No Categories Yet</option>';
			}else{
				while ($row = $this->fetch_array($fecth_row)) {
					echo 
					'<option value='.$row["id"].'>'.$row["categories_item"].'</option>';
				}
			}
	}
	public function getTotalUser(){
		$fecth_row = $this->allfromdbtbl('user');
		$count = $this->countrows('user');
		echo $count;
	}
	public function getTotalAdmin(){
		$fecth_row = $this->allfromdbtbl('admin');
		$count = $this->countrows('admin');
		echo $count;
	}
	public function getTotalIncomeCategory(){
		$fecth_row = $this->allfromdbtbl('income_categories');
		$count = $this->countrows('income_categories');
		echo $count;
	}
	public function getTotalExpenditureCategory(){
		$fecth_row = $this->allfromdbtbl('expenditure_categories');
		$count = $this->countrows('expenditure_categories');
		echo $count;
	}
	
	public function listIncomeCategories(){
		$fecth_row = $this->allfromdbtbl('income_categories');
		$count = $this->countrows('income_categories'); 
		$output= "
			<caption>Total Number of Income Category Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>S/N</th>
                    <th>Category</th>
                    <th>Added By</th>
					<th>Time Added</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No Income Category Available Yet.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($fecth_row)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['added_by']."</td>
							<td>".$row['date_time_added']."</td>
							<td width='100'>
								<button class='btn btn-danger btn-sm' title='Delete Issues'
								onClick='delIncomeCategories(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
							 </td>
						</tr>\n";
						$i++;
				}
				echo $output;
			}
	}
	public function listIncomeSubCategories(){
		$fecth_row = $this->allfromdbtbl('income_sub_categories');
		$count = $this->countrows('income_sub_categories'); 
		$output= "
			<caption>Total Number of Income Sub Category Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>S/N</th>
                    <th>Category</th>
					<th>Sub Category</th>
                    <th>Added By</th>
					<th>Time Added</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No Income Sub Category Available Yet.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($fecth_row)) {
					$s = "SELECT * FROM `income_categories` WHERE id = '".$row['categories_item']."'";
					$q = $this->query($s);
					$f = $this->fetch_array($q);
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$f['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['added_by']."</td>
							<td>".$row['date_time_added']."</td>
							<td width='100'>
								<button class='btn btn-danger btn-sm' title='Delete Issues'
								onClick='delIncomeSubCategories(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
							 </td>
						</tr>\n";
						$i++;
				}
				echo $output;
			}
	}
	public function listExpenditureCategories(){
		$fecth_row = $this->allfromdbtbl('expenditure_categories');
		$count = $this->countrows('expenditure_categories'); 
		$output= "
			<caption>Total Number of Expenditure Category Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>S/N</th>
                    <th>Category</th>
                    <th>Added By</th>
					<th>Time Added</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No Expenditure Category Available Yet.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($fecth_row)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['added_by']."</td>
							<td>".$row['date_time_added']."</td>
							<td width='100'>
								<button class='btn btn-danger btn-sm' title='Delete Issues'
								onClick='delExpenditureCategories(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
							 </td>
						</tr>\n";
						$i++;
				}
				echo $output;
			}
	}
	
	public function listExpenditureSubCategories(){
		$fecth_row = $this->allfromdbtbl('expenditure_sub_categories');
		$count = $this->countrows('expenditure_sub_categories'); 
		$output= "
			<caption>Total Number of Expenditure Sub Category Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>S/N</th>
                    <th>Category</th>
					<th>Sub Category</th>
                    <th>Added By</th>
					<th>Time Added</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No Expenditure Sub Category Available Yet.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($fecth_row)) {
					$s = "SELECT * FROM `expenditure_categories` WHERE id = '".$row['categories_item']."'";
					$q = $this->query($s);
					$f = $this->fetch_array($q);
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$f['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['added_by']."</td>
							<td>".$row['date_time_added']."</td>
							<td width='100'>
								<button class='btn btn-danger btn-sm' title='Delete Issues'
								onClick='delExpenditureSubCategories(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
							 </td>
						</tr>\n";
						$i++;
				}
				echo $output;
			}
	}
	
	public function listAdmin(){
		$fecth_row = $this->allfromdbtbl('admin');
		$count = $this->countrows('admin'); 
		$output= "
			<caption>Total Number of Admin Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>S/N</th>
                    <th>Username</th>
					<th>Password</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No Admin Available Yet.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($fecth_row)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['username']."</td>
							<td>".$row['password']."</td>
							<td width='100'>
								<button class='btn btn-danger btn-sm' title='Delete Issues'
								onClick='delAdmin(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
							 </td>
						</tr>\n";
						$i++;
				}
				echo $output;
			}
	}
	
	public function listUser(){
		$fecth_row = $this->allfromdbtbl('user');
		$count = $this->countrows('user'); 
		$output= "
			<caption>Total Number of User Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>S/N</th>
                    <th>Username</th>
					<th>Password</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No User Available Yet.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($fecth_row)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['username']."</td>
							<td>".$row['password']."</td>
							<td width='100'>
								<button class='btn btn-danger btn-sm' title='Delete Issues'
								onClick='delUser(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
							 </td>
						</tr>\n";
						$i++;
				}
				echo $output;
			}
	}
	
	public function list_daily_income(){
		$sql = 'SELECT * FROM `income_category_amount_entry` WHERE DATE(date_added)=CURDATE()';
		$query = $this->query($sql);
		$count = $this->num_rows($query);
		$output= "
			<caption>Total Number of Daily Income Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>#</th>
					<th>Category</th>
                    <th>Sub Categories</th>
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
				while ($row = $this->fetch_array($query)) {
					
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['amount']."</td>
							<td>
							<button class='btn btn-warning btn-sm' title='Edit Daily Income' data-toggle='modal' data-target='#editmodal-".$row['id']."'><i class='fa fa-edit'></i></button>
							<button class='btn btn-danger btn-sm' title='Delete Daily Income' onClick='delDailyIncome(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
								&nbsp;
							 </td>
						</tr>\n";
						$i++;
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
                    </div></div><!-- /.modal -->
                   <?php
				}
				echo $output;
			}
			
	}
	
	public function list_daily_expenditure(){
		$sql = 'SELECT * FROM `expenditure_category_amount_entry` WHERE DATE(date_added)=CURDATE()';
		$query = $this->query($sql);
		$count = $this->num_rows($query);
		$output= "
			<caption>Total Number of Daily expenditure Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>#</th>
					<th>Category</th>
                    <th>Sub Categories</th>
					<th>Amount</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No expenditure Available.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($query)) {
					
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['amount']."</td>
							<td>
							<button class='btn btn-warning btn-sm' title='Edit Daily Expenditure' data-toggle='modal' data-target='#editmodal-".$row['id']."'><i class='fa fa-edit'></i></button>
							<button class='btn btn-danger btn-sm' title='Delete Daily Expenditure' onClick='delDailyExpenditure(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
								&nbsp;
							 </td>
						</tr>\n";
						$i++;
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
                        					<i class="fa fa-edit"></i>&nbsp; <strong>EDIT Daily Expenditure Categories Amount</strong>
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
                                	<button type="button" onclick="updateDailyExpenditure(<?php echo $row['id']?>)" class="btn btn-primary" id="updateDailyExpenditureBtn-<?php echo $row['id']?>">Update</button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                           	</div>
                        </div><!-- /.modal-content -->
                    </div></div></div><!-- /.modal -->
                   <?php
				}
				echo $output;
			}
			
	}
	
	public function list_yearly_income(){
		$sql = 'SELECT * FROM `income_category_amount_entry` WHERE YEAR(date_added)=YEAR(now())';
		$query = $this->query($sql);
		$count = $this->num_rows($query);
		$output= "
			<caption>Total Number of Yearly Income Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>#</th>
					<th>Category</th>
                    <th>Sub Categories</th>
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
				while ($row = $this->fetch_array($query)) {
					
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['amount']."</td>
							<td>
							<button class='btn btn-warning btn-sm' title='Edit Yearly Income' data-toggle='modal' data-target='#editmodal-".$row['id']."'><i class='fa fa-edit'></i></button>
							<button class='btn btn-danger btn-sm' title='Delete Yearly Income' onClick='delDailyIncome(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
								&nbsp;
							 </td>
						</tr>\n";
						$i++;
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
                        					<i class="fa fa-edit"></i>&nbsp; <strong>EDIT Yearly Income Categories Amount</strong>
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
                    </div></div></div>
                   <?php
				}
				echo $output;
			}
			
	}
	
	public function list_yearly_expenditure(){
		$sql = 'SELECT * FROM `expenditure_category_amount_entry` WHERE YEAR(date_added)=YEAR(now())';
		$query = $this->query($sql);
		$count = $this->num_rows($query);
		$output= "
			<caption>Total Number of Yearly expenditure Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>#</th>
					<th>Category</th>
                    <th>Sub Categories</th>
					<th>Amount</th>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No expenditure Available.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($query)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['amount']."</td>
							<td>
							<button class='btn btn-warning btn-sm' title='Edit Yearly Expenditure' data-toggle='modal' data-target='#editmodal-".$row['id']."'><i class='fa fa-edit'></i></button>
							<button class='btn btn-danger btn-sm' title='Delete Yearly Expenditure' onClick='delDailyExpenditure(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
								&nbsp;
							 </td>
						</tr>\n";
						$i++;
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
                        					<i class="fa fa-edit"></i>&nbsp; <strong>EDIT Monthly Expenditure Categories Amount</strong>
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
                                	<button type="button" onclick="updateDailyExpenditure(<?php echo $row['id']?>)" class="btn btn-primary" id="updateDailyExpenditureBtn-<?php echo $row['id']?>">Update</button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                           	</div>
                        </div><!-- /.modal-content -->
                    </div></div><!-- /.modal -->
                   <?php
				}
				echo $output;
			}
			
	}
	
	
	
	public function list_monthly_income(){
		$sql = 'SELECT * FROM `income_category_amount_entry` WHERE MONTH(date_added)=MONTH(now())';
		$query = $this->query($sql);
		$count = $this->num_rows($query);
		$output= "
			<caption>Total Number of Monthly Income Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>#</th>
					<th>Category</th>
                    <th>Sub Categories</th>
					<th>Amount</th>
					<th>Date</th>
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
				while ($row = $this->fetch_array($query)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['amount']."</td>
							<td>".$row['date_added']."</td>
							<td>
							<button class='btn btn-warning btn-sm' title='Edit Monthly Income' data-toggle='modal' data-target='#editmodal-".$row['id']."'><i class='fa fa-edit'></i></button>
							<button class='btn btn-danger btn-sm' title='Delete Monthly Income' onClick='delDailyIncome(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
								&nbsp;
							 </td>
						</tr>\n";
						$i++;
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
                        					<i class="fa fa-edit"></i>&nbsp; <strong>EDIT Monthly Income Categories Amount</strong>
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
                    </div></div><!-- /.modal -->
                   <?php
				}
				echo $output;
			}
			
	}
	
	
	
	public function list_monthly_expenditure(){
		$sql = 'SELECT * FROM `expenditure_category_amount_entry` WHERE MONTH(date_added)=MONTH(now())';
		$query = $this->query($sql);
		$count = $this->num_rows($query);
		$output= "
			<caption>Total Number of Monthly expenditure Availbale &nbsp;<span class='badge'>".$count."</span></caption>
			 <thead>
                <tr style='background:#036; color:#fff;'>
                    <th>#</th>
					<th>Category</th>
                    <th>Sub Categories</th>
					<th>Amount</th>
					<td>Date Added</td>
					<th>Action</th>
                </tr>
            </thead>
			<tbody>";
			if($count==0){
				echo $output.='<tr><td colspan="10"><b>No expenditure Available.</b></td></tr>';
			} else{
				$x=0;
				$x++; 
				$classColor = ($x%2 == 0)? 'whiteBackground': 'lightBlue';
				
				$i=1;
				while ($row = $this->fetch_array($query)) {
					$output.= 
						"<tr class='$classColor'>
							<td>{$i}</td>
							<td>".$row['categories_item']."</td>
							<td>".$row['sub_categories']."</td>
							<td>".$row['amount']."</td>
							<td>".$row['date_added']."</td>
							<td>
							<button class='btn btn-warning btn-sm' title='Edit Monthly Expenditure' data-toggle='modal' data-target='#editmodal-".$row['id']."'><i class='fa fa-edit'></i></button>
							<button class='btn btn-danger btn-sm' title='Delete Monthly Expenditure' onClick='delDailyExpenditure(".$row['id'].")' data-toggle='modal' data-target='#delmodal'><i class='fa fa-trash'></i></button>
								&nbsp;
							 </td>
						</tr>\n";
						$i++;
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
                        					<i class="fa fa-edit"></i>&nbsp; <strong>EDIT Monthly Expenditure Categories Amount</strong>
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
                                	<button type="button" onclick="updateDailyExpenditure(<?php echo $row['id']?>)" class="btn btn-primary" id="updateDailyExpenditureBtn-<?php echo $row['id']?>">Update</button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                           	</div>
                        </div><!-- /.modal-content -->
                    </div></div><!-- /.modal -->
                   <?php
				}
				echo $output;
			}
			
	}
	
	public function updateDailyIncome($amount,$id){
		$sql = "UPDATE `income_category_amount_entry` SET `amount` = '$amount' WHERE `id` = '$id'"; 
		$sql_run  = $this->query($sql);
		if($sql_run){
			echo 1;
		} else {
			echo 0;
		}
	}
	
	public function updateDailyExpenditure($amount,$id){
		$sql = "UPDATE `expenditure_category_amount_entry` SET `amount` = '$amount' WHERE `id` = '$id'"; 
		$sql_run  = $this->query($sql);
		if($sql_run){
			echo 1;
		} else {
			echo 0;
		}
	}
	public function updateMonthlyIncome($amount,$id){
		$sql = "UPDATE `income_category_amount_entry` SET `amount` = '$amount' WHERE `id` = '$id'"; 
		$sql_run  = $this->query($sql);
		if($sql_run){
			echo 1;
		} else {
			echo 0;
		}
	}
	public function updateMonthlyExpenditure($amount,$id){
		$sql = "UPDATE `expenditure_category_amount_entry` SET `amount` = '$amount' WHERE `id` = '$id'"; 
		$sql_run  = $this->query($sql);
		if($sql_run){
			echo 1;
		} else {
			echo 0;
		}
	}
	
	public function gen_date(){
		$date = "";
		for($a=0; $a< 10; $a++)
		 { 
		   for($b=1; $b<10; $b++)
			  {
				  $num=$a.$b;
				  if($num>=32){
					  break;
				  }else{
				  $date .= "<option value='$num'>$num</option>";
				  }
				  
			  }
		 }
		echo $date;
	}
	private function list_month($month=""){
		switch ($month) {
			case 1: 
			$month = "January";
			break;
			
			case 2: 
			$month = "Febuary";
			break;
			
			case 3: 
			$month = "March";
			break;
			
			case 4: 
			$month = "April";
			break;
			
			case 5: 
			$month = "May";
			break;
			
			case 6: 
			$month = "June";
			break;
			
			case 7: 
			$month = "July";
			break;
			
			case 8: 
			$month = "August";
			break;
			
			case 9: 
			$month = "September";
			break;
			
			case 10: 
			$month = "October";
			break;
			
			case 11: 
			$month = "November";
			break;
			
			case 12: 
			$month = "December";
			break;
			case 13: 
			$month = "--Select Month--";
			break;
		}
		
		return $month;
	}		
	
	public function gen_month(){
		$month = "";
		for($a=0; $a< 9; $a++)
		 { 
		   for($b=1; $b<=10; $b++)
			  {
				  $num=$a.$b;
				  if($num>=14){
					  break;
				  }else{
				  $month .="<option value='$num'>".$this->list_month($num)."</option>";
				  }
				  
			  }
		 }
		echo $month;
	}
	
	public function gen_year(){
		$year = "";
		for ($y=date("Y"); $y>=2012; $y--) {
		  $year .= "<option value='$y'>$y</option>";
		}
		echo $year;
	}
}
$admin = new AdminClass();
?>