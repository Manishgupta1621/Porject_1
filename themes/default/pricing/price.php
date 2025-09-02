<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/price.css" media="screen">
<link href='http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet' type='text/css'>
<section class="pricing_wraper">
  <div class="container">
    <div class="price_heading">
      <h3>Pricing</h3>
    </div>
    <div class="pricing_columns">
      <div class="row">
        <?php if(isset($subscriptionPlans) && is_array($subscriptionPlans) && count($subscriptionPlans)>0){ foreach($subscriptionPlans as $plan){ ?>
        <div class="col-md-33 col-sm-33 col-xs-100">
          <div class="pricing-cost">
            <h5><?php echo $plan['Name'];?></h5>
            <h1>$<?php echo $plan['Price'];?></h1>
            <h6>Per user/Month</h6>
            <p>Basic sales tracking and customer management for up to 5 users</p>
            <a href="<?php echo site_url('subscriptions/paymethod/'.$plan['ID']);?>">Buy Plan</a> </div>
        </div>
        <?php } } ?>
      </div>
    </div>
    <div class="pricing_additional">
      <h5>No need to choose a plan now. Start your some featured with free account today. No credit card required.</h5>
      <p>Talk to sales at +1-855-964-1010</p>
    </div>
    <div class="all_features">
      <h5>All Features</h5>
      <div class="pricing_table">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Features</th>
                <th>Starter</th>
                <th>Professional</th>
                <th>Enterprise</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><a href="#">Risk Free Trial Period</a></td>
                <td class="table_item"><span>14 Days</span></td>
                <td class="table_item"><span>14 Days</span></td>
                <td class="table_item"><span>14 Days</span></td>
              </tr>
              <tr>
                <td><a href="#">Leads, Contacts, Deals and Tasks</a></td>
                <td>Unlimited</td>
                <td>Unlimited</td>
                <td>Unlimited</td>
              </tr>
              <tr>
                <td><a href="#">Document Storage</a></td>
                <td>2GB/User</td>
                <td>2GB/User</td>
                <td>2GB/User</td>
              </tr>
              <tr>
                <td><a href="#">Mobile apps</a></td>
                <td><i class="fa fa-check-circle"></i></td>
                <td><i class="fa fa-check-circle"></i></td>
                <td><i class="fa fa-times-circle"></i></td>
              </tr>
              <tr>
                <td><a href="#">Mobile apps</a></td>
                <td><i class="fa fa-check-circle"></i></td>
                <td><i class="fa fa-check-circle"></i></td>
                <td><i class="fa fa-times-circle"></i></td>
              </tr>
              <tr>
                <td><a href="#">Mobile apps</a></td>
                <td><i class="fa fa-check-circle"></i></td>
                <td><i class="fa fa-check-circle"></i></td>
                <td><i class="fa fa-times-circle"></i></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
