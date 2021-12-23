<?php
global $bookingultrapro;
$currency_symbol =  $bookingultrapro->get_option('paid_membership_symbol');
$orders = $bookingultrapro->order->get_all();

$howmany = "";
$year = "";
$month = "";
$day = "";

if(isset($_GET["howmany"]))
{
	$howmany = $_GET["howmany"];		
}

if(isset($_GET["month"]))
{
	$month = $_GET["month"];		
}

if(isset($_GET["day"]))
{
	$day = $_GET["day"];		
}

if(isset($_GET["year"]))
{
	$year = $_GET["year"];		
}
		
?>
   <h1><?php _e('Payments','booking-ultra-pro'); ?></h1>
         
         <div class="bup-sect welcome-panel">
          <form action="" method="get">
         <input type="hidden" name="page" value="bookingultra-orders" />
         <ul class="subsubsub">
            <li class="all"><a href="#" class="current" aria-current="page">Total <span class="count">(<?php echo $bookingultrapro->order->total_result;?>)</span></a></li>  
        </ul>
          <div class="tablenav top" style="margin-bottom: 12px;">
              <input type="text" name="keyword" id="keyword" placeholder="<?php _e('write some text here ...','booking-ultra-pro'); ?>" />

              <select name="month" id="month">
               <option value="0" selected="selected"><?php _e('Select Month','booking-ultra-pro'); ?></option>
               <?php
        
        $i = 1;
              
        while($i <=12){
        ?>
               <option value="<?php echo $i?>"  <?php if($i==$month) echo 'selected="selected"';?>><?php echo $i?></option>
               <?php 
          $i++;
         }?>
             </select>
             <select name="day" id="day">
               <option value="0" selected="selected"><?php _e('Select Day','booking-ultra-pro'); ?></option>
               <?php
        
        $i = 1;
              
        while($i <=31){
        ?>
               <option value="<?php echo $i?>"  <?php if($i==$day) echo 'selected="selected"';?>><?php echo $i?></option>
               <?php 
          $i++;
         }?>
             </select>
             <select name="year" id="year">
               <option value="0" selected="selected"><?php _e('Select Year','booking-ultra-pro'); ?></option>
               <?php
        
        $i = 2014;
              
        while($i <=2020){
        ?>
               <option value="<?php echo $i?>" <?php if($i==$year) echo 'selected="selected"';?> ><?php echo $i?></option>
               <?php 
          $i++;
         }?>
             </select>
             <select name="howmany" id="howmany">
                <option value="0"><?php _e('Per Page','booking-ultra-pro'); ?></option>
               <option value="20" <?php if(20==$howmany ||$howmany =="" ) echo 'selected="selected"';?>>20</option>
                <option value="40" <?php if(40==$howmany ) echo 'selected="selected"';?>>40</option>
                 <option value="50" <?php if(50==$howmany ) echo 'selected="selected"';?>>50</option>
                  <option value="80" <?php if(80==$howmany ) echo 'selected="selected"';?>>80</option>
                   <option value="100" <?php if(100==$howmany ) echo 'selected="selected"';?>>100</option>
               
          </select>
          <button class="button"><?php _e('Filter','booking-ultra-pro'); ?></button>
          </div>
        </form>
         <table width="100%" class="wp-list-table widefat fixed posts table-generic">
            <thead>

                <tr>
                    <th width="4%"><?php _e('#', 'booking-ultra-pro'); ?></th>
                    <th width="6%"><?php _e('A. #', 'booking-ultra-pro'); ?></th>
                     <th width="11%"><?php _e('Date', 'booking-ultra-pro'); ?></th>
                    
                    <th width="23%"><?php _e('Client', 'booking-ultra-pro'); ?></th>
                     <th width="18%"><?php _e('Service', 'booking-ultra-pro'); ?></th>
                    <th width="16%"><?php _e('Transaction ID', 'booking-ultra-pro'); ?></th>
                    
                     <th width="9%"><?php _e('Method', 'booking-ultra-pro'); ?></th>
                     <th width="9%"><?php _e('Status', 'booking-ultra-pro'); ?></th>
                    <th width="9%"><?php _e('Amount', 'booking-ultra-pro'); ?></th>
                </tr>

            </thead>
        
         <?php
				
				if (!empty($orders)){
				
				
				?>
        
          
            
            <tbody>
            
            <?php 
			foreach($orders as $order) {
				
				$client_id = $order->booking_user_id;				
				$client = get_user_by( 'id', $client_id );
					
			?>
              

                <tr>
                    <td><?php echo $order->order_id; ?></td>
                    <td><?php echo  $order->booking_id; ?></td>
                     <td><?php echo  date("m/d/Y", strtotime($order->order_date)); ?></td>
                    <td><?php echo $client->display_name; ?> (<?php echo $client->user_login; ?>)</td>
                    <td><?php echo $order->service_title; ?> </td>
                    <td><?php echo $order->order_txt_id; ?></td>
                     
                      <td><?php echo $order->order_method_name; ?></td>
                      <td><?php echo $order->order_status; ?></td>
                   <td> <?php echo $currency_symbol.$order->order_amount; ?></td>
                </tr>
                
                
                <?php
					}
					
					} else {
			?>
      <tr>
        <td colspan="12"><?php _e('There are no transactions yet.','booking-ultra-pro'); ?></td>
      </tr>
			
			<?php	} ?>

            </tbody>
        </table>
        
        
        </div>
        
