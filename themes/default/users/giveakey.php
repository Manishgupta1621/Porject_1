<?php include('peopleJS.php'); ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>
<script type="text/javascript">

function restRightPanel(){

 var window_height = $(window).height();
 var JobCrapperTopHeader = $('.JobCrapperTopHeader').height();
 var JobCrapperNavigation = $('.JobCrapperNavigation').height();
 
 var head_height = JobCrapperTopHeader + JobCrapperNavigation;
 var total_window_height = window_height - head_height - 150; 
 
 $('#add_venderpage').css('height',total_window_height+'px');
}

$( window ).resize(function() {
 restRightPanel();
});
 
$( window ).load(function() {
  restRightPanel();
});
$(function(){ 
  

$('#CompanyID').multiselect({
      buttonText: function(options) {
    if (options.length == 0) {
          return 'None selected ';
        }
        else if (options.length > 1) {
          return options.length + ' selected ';
        }
        else {
          var selected = '';
          options.each(function() {
            selected += $(this).text() + ', ';
          });
          return selected.substr(0, selected.length -2) + ' ';
        }
      },  
  });

  $('#phone_number').autocomplete({
    source: function( request, response ) {
      $.ajax({
        url : '<?php echo site_url('commoncontact/auto_complete_phone_number');?>',
        dataType: "json",
        method: 'post',
      data: {
         phonenumber: request.term,
      },
       success: function( data ) {
         response( $.map( data, function( item ) {          
         return {
            label: item.PhoneNumber  ,
            value: item.PhoneNumber ,
            data : item
        }
        }));
      }
      });
    },
    autoFocus: true, 
    minLength: 0,
    select: function( event, ui ) {
    if(event.keyCode == 13) {
      $("#phone_number").val(''); 
    }
    var item = ui.item.data( "item.autocomplete" );
    $("#phone_number").focus(); 
  }
  });

  });

$(function(){
  $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
  $("#phone_number").mask("(999)-999-9999");
});


</script>

<script>
function GiveKey(to_user_id){
        $.ajax({
          type: "POST",
          url:  "<?php echo site_url('cards/givekeypermission');?>",
          data: {from_user_id : <?php echo $this->session->userdata('user_id');?>,to_user_id:to_user_id}, 
          success: function(resp){
          //  alert("ddd");
            $('#myModal_1').html(resp).modal(); 
            $('.modal-dialog').css('width', '1000px');
          } 
        });
        $('.iconcard_give_key').show();

  }


function setAutoCompleteOFF(tm){
    if(typeof tm =="undefined"){tm=10;}
    try{
    var inputs=$(".auto-complete-off,input[autocomplete=off]"); 
    setTimeout(function(){
        inputs.each(function(){     
            var old_value=$(this).attr("value");            
            var thisobj=$(this);            
            setTimeout(function(){  
                thisobj.removeClass("auto-complete-off").addClass("auto-complete-off-processed");
                thisobj.val(old_value);
            },tm);
         });
     },tm); 
    }catch(e){}
  }
 $(function(){                                              
        setAutoCompleteOFF();
    }); 
</script>

<div id="add_venderpage">
  <div class="container">
    <h3 class="subtitle">Give a key</h3>
    <div class="adduser_sec white_sec">
   
      <div class="row">
       <div class="top-margin clearfix col-md-75 col-sm-50 col-xs-100">


          <?php if($this->session->flashdata('message')) { echo '<p class="error">'.$this->session->flashdata('message').'</p>'; }?>
           

         
              <form name="addvendor" id="addvendor" method="post" action="" class="small_row_release">
    
                <!--First name-->
            <div class="top-margin clearfix col-md-33 col-sm-50 col-xs-50">
            <div class="slider_content_row_2">
              <label class="full_label">First Name: <span class="text-danger">*</span><span class="grey"><?php echo $userFirstName; ?></span></label>
              <div class="slider_txtfield">
                <input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php if($this->input->post('first_name')) { echo  $this->input->post('first_name'); }else { echo $userFirstName; } ?>">
                <?php echo form_error('first_name','<p class="error">','</p>');?></div>
                </div>
            </div>
            <!--Last name-->
            <div class="top-margin clearfix col-md-33 col-sm-50 col-xs-50">
            <div class="slider_content_row_2">
              <label class="full_label">Last Name: <span class="text-danger">*</span>
        <span class="grey"><?php echo $userLastName; ?></span>
        </label>
              <div class="slider_txtfield">
                <input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php if($this->input->post('last_name')) { echo  $this->input->post('last_name'); }else { echo $userLastName; } ?>">
                <?php echo form_error('last_name','<p class="error">','</p>');?></div>
                </div>
            </div>

          <!--Email Address-->
          <div class="top-margin clearfix col-md-33 col-sm-50 col-xs-100">
              <div class="slider_content_row_2">
              <label class="full_label">Email Address: <span class="text-danger">*</span>
              <span class="grey"><?php echo $userEmailAddress; ?></span>
              </label>
              <div class="slider_txtfield">
              <input type="text" name="useremail" autocomplete="off" id="useremail" maxlength = "100" class="form-control auto-complete-off" value="<?php if($this->input->post('useremail')) { echo  $this->input->post('useremail'); }else { echo $userEmailAddress; } ?>">
              <?php echo form_error('useremail','<p class="error">','</p>');?></div>
              </div>
            </div>

             <!--Company -->
            <div class="top-margin clearfix col-md-33 col-sm-50 col-xs-50">
            <div class="slider_content_row_2">
              <label class="full_label">Company: <span class="text-danger">*</span></label>
             <div class="slider_txtfield company_multi_dropdown">
                    <select class="form-control" name="CompanyID[]" id="CompanyID" multiple="multiple" >
                  <?php foreach($companyList as $list) { ?>
                  <option value="<?php echo $list['ID'];?>"><?php echo $list['Name'];?></option>
                  <?php } ?>
                </select>
                 <?php echo form_error('CompanyID[]','<p class="error">','</p>');?>
              </div>
              </div>
            </div>

            <!--Company Role -->
            <div class="top-margin clearfix col-md-33 col-sm-50 col-xs-50">
            <div class="slider_content_row_2">
              <label class="full_label">Company Role:<span class="text-danger">*</span></label>
              <div class="slider_txtfield text-left">
              <select class="form-control" name="CompanyRoleID"  id="CompanyRoleID" onchange="GiveKey(this.value)" >
              <?php foreach($CompanyRoleList as $cmrole) {?>
              <option value="<?php echo $cmrole['ID'];?>"><?php echo $cmrole['Label'];?></option>
              <?php } ?>
              </select>
               <?php echo form_error('CompanyRoleID','<p class="error">','</p>');?>
              </div>
              </div>
            </div>

              <!--Phone -->
             <div class="top-margin clearfix form-group col-md-33 col-sm-50 col-xs-100">
              <div class="slider_content_row_2">
              <div class="slider_txtfield">
                 <input type="hidden" id="countnum" name="countnum" value="1">
                 <input type="hidden" id="keyuser" name="keyuser" value="1">
                 <input type="hidden" name="user_role_id" id="user_role_id" value="3">
                 <?php echo form_error('phone_number','<p class="error">','</p>');?>
              </div>

              </div>
            </div>


          <div class="top-margin clearfix form-group col-md-75 col-sm-100 col-xs-100">
              <button class="btn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>people-management'">Cancel</button>
          </div>
          <div class="top-margin clearfix form-group col-md-25 col-sm-100 col-xs-100" style="text-align: right;">
              <button class="btn btn-action greenbtn" type="submit"  style="text-align: right;">Issue Key</button>
          </div>

            </form>
         </div>

    <div class="top-margin clearfix col-md-25 col-sm-50 col-xs-100">
    <p>Issuing a key costs $25 per key per Month. Company Roles have preset permissions. If you want to apply custom permissions, make sure you go customize the key</p>
    <i class="fa fa-key custmKeyIcon" aria-hidden="true"></i>
      </div>
    
    
     
    </div>
  </div>
  <div class="container text-center"> </div>
</div>
<!--<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>-->