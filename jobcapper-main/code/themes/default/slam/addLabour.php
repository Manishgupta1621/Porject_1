<link href="<?php echo SITE_THEME;?>/default/assets/jtable/css/jquery-ui-1.8.16.custom.css" rel="stylesheet" type="text/css" />
<link href="<?php echo SITE_THEME;?>/default/assets/jtable/css/jtable.css" rel="stylesheet" type="text/css" />
<link href="<?php echo SITE_THEME;?>/default/assets/jtable/css/validationEngine.jquery.css" rel="stylesheet" type="text/css" />
<script src="//code.jquery.com/jquery-1.12.0.min.js"></script> 
<script src="//code.jquery.com/ui/1.11.1/jquery-ui.min.js"></script> 
<script src="<?php echo SITE_THEME;?>/default/assets/jtable/js/jquery.jtable.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>/default/assets/jtable/js/jquery.validationEngine.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>/default/assets/jtable/js/jquery.validationEngine-en.js" type="text/javascript"></script>
<?php
 $link = current_url();
    $link_array = explode('/',$link);
    $swithUrl = end($link_array);
?>
<div class="container container-slam">
	<h3 class="subtitle-changeestimate">Estimate
		<span class="changeEstimateSlam">($<?php echo number_format($this->session->userdata('SlamEstimate'),2)?>)</span>
	</h3>
	<h3 class="subtitle-changeestimate">Labor Estimate <span class="material_estimate_span">($1050.00)</span></h3>
   <div class="addition_btns"><a class="add_trade js-open" data-toggle="modal" data-target="#example-content"><img src="<?php echo SITE_THEME;?>/default/assets/images/tradeimages/plus.png" alt="" />Add Trade</a> <a class="" href="javascript:void(0);" onclick="work_order();">Create Work Order</a>
   <a class="switchSlam" href="<?php echo base_url()?>slam/addSlam/<?php echo $swithUrl?>">Go To Material</a>
</div>
	<div id="trade_tabs">
		<ul style="display:none"></ul>
		<div id="dynamicTrades"></div>
	</div>
</div>

<!-- trade pop up -->
<div id="example-content" class="trades_area modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h3>select TRADE CATEGORIES</h3>
      </div>
      <div class="modal-body">
        <ul>
			<?php
			if(!empty($trades)){
				foreach($trades as $trade){?>
			<li class="tradepopupname" id="trade_<?php echo $trade->ID?>"> <a><img src="<?php echo SITE_THEME;?>/default/assets/images/tradeimages/<?php echo $trade->Label?>" alt="" /><span><?php echo $trade->Name?></span></a> </li>
			<?php } } ?>
		</ul>
  <!--<a>Add category</a> -->
      </div>
    </div>

  </div>
</div>

<!--Estimate popup-->
<div id="estimate-update" class="trades_area modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h3>Estimate Update</h3>
      </div>
	   <div class="modal-body">
			<div class="form-group">
				<label for="inputEmail3" class="col-sm-21 control-label">Estimate</label><br>
			   <div class="col-sm-60">
				  <input type="text" placeholder="Estimate" id="estimate-update-txt" class="form-control" value="<?php echo number_format($this->session->userdata('SlamEstimate'),2)?>">
				  <input type="hidden" id="estimate-slam-id" class="form-control" value="<?php echo $this->session->userdata('SlamID')?>">
				</div>
			 </div>
			 <div class="form-group form-group-custom">
				<button class="btn-estimate" type="button">
					Update
				</button>
			 </div>
		</div>
        </div>
	</div>
 </div>
</div>

<script>
$(document).ready(function(){
	$.extend(true, $.hik.jtable.prototype.options.messages, {
        addNewRecord: 'Add Labor Item',
		editRecord:'Edit Labor Item'
    });
	var ESTIMATEDTOTAL=0;
	var ESTIMATEDTOTALDEC=0;
	var BASEURL='<?php echo base_url()?>';
	//show total according to qty and price
	$(document).on('change','#Edit-qty',function(){
		if($('#Edit-price').val() !='' && $(this).val()!=''){
			var total=parseFloat($('#Edit-price').val())*parseFloat($(this).val());
			$('#Edit-Cost').val(total);
		}else{
			$('#Edit-Cost').val('');
		}	
	});
	$(document).on('change','#Edit-price',function(){
		if($('#Edit-qty').val() !='' && $(this).val()!=''){
			var total=parseFloat($('#Edit-qty').val())*parseFloat($(this).val());
			$('#Edit-Cost').val(total);
		}else{
			$('#Edit-Cost').val('');
		}	
	});
	
	var LASTTABLEID='a_0';
	//trade name pop up click 
	$('.tradepopupname').click(function(){      
		//if selected class not added to current
		if(!$(this).hasClass('selected')){       
			$(this).addClass('selected');          
		}
		var currentId=$(this).attr('id').split("_")[1];
		var tradename=$(this).find('span').text();
		TABLEIDSPLIT=parseInt(LASTTABLEID.split("_")[1])+1;
		LASTTABLEID="a_"+TABLEIDSPLIT;
		var tradeLeftCategoryClass=tradename.toLowerCase();
		if(tradeLeftCategoryClass.indexOf('/') > 0){
			tradeLeftCategoryClass=tradeLeftCategoryClass.split("/")[0];
		}
		$("#trade_tabs ul").append('<li class="'+tradeLeftCategoryClass+'" data-id="'+currentId+'"> <a href="#'+LASTTABLEID+'"><span></span><i>'+tradename+'</i><b class="deleteTradeJob">x</b></a> </li>');  
		$("#trade_tabs").append("<div id='"+LASTTABLEID+"'></div>");
		$("#currentTradeId").remove();
		$("#trade_tabs").after("<input type='hidden' id='currentTradeId' value='"+currentId+"'/>");
		
		if(LASTTABLEID=='a_1'){
			$("#trade_tabs ul").show();
		}
		//jtable dynamic
		$('#'+LASTTABLEID).jtable({
			//title: 'Table of people',
			actions: {
				listAction: BASEURL+'slam/labourList/'+currentId,
				createAction: '<?php echo site_url('slam/addLabourInfo')?>',
				updateAction: '<?php echo site_url('slam/editSCope')?>',
				deleteAction: '<?php echo site_url('slam/delete')?>'
			},
			fields: {
				ID: {
					key: true,
					create: false,
					edit: false,
					list: false
				},
				SlamID: {
					visibility: 'hidden',
					title: 'Slam Id',
					width: '40%',
					edit:false,
					create: false
				},
				TradeID: {
					visibility: 'hidden',
					title: 'Trade Id',
					width: '20%',
					edit:false
				},
				work_description: {
					title: 'Work Description',
					width: '20%',
					type: 'textarea'
				},
				qty: {
					title: 'Qty',
					width: '20%',
				},
				Type: {
					visibility: 'hidden',
					title: 'Type',
					width: '20%',
					edit: false,
					create:false
				},
				price: {
					title: 'Price($)',
					width: '30%',
				},
				Cost: {
					title: 'Total($)',
					width: '20%'
				}
			},
			rowInserted: function (event, data) { 
				console.log(data);
				if(data.isNewRow==true){
					ESTIMATEDTOTAL=ESTIMATEDTOTAL+parseFloat(data.record.Cost);
					$('.material_estimate_span').show().text("($"+CurrencyFormatted(ESTIMATEDTOTAL)+")");
				}
			},
			rowUpdated:function (event, data) { 
				console.log(data);
				ESTIMATEDTOTAL=ESTIMATEDTOTAL+parseFloat(data.record.Cost)-ESTIMATEDTOTALDEC;
				$('.material_estimate_span').show().text("($"+CurrencyFormatted(ESTIMATEDTOTAL)+")");
				
			},
			recordDeleted:function (event, data) { 
				ESTIMATEDTOTAL=ESTIMATEDTOTAL-parseFloat(data.record.Cost);
				$('.material_estimate_span').show().text("($"+CurrencyFormatted(ESTIMATEDTOTAL)+")");
			},
			formCreated: function(event, data) {
				if(typeof data.record!='undefined'){
					if(data.record.Cost!=''){
						ESTIMATEDTOTALDEC=data.record.Cost;
					}
					
				}
				
				data.form.find('textarea[name="work_description"]').addClass('validate[required]').attr('placeholder','Please enter description');
                data.form.find('input[name="qty"]').addClass('validate[required,custom[number]]').attr('placeholder','0.00');
                data.form.find('input[name="Cost"]').addClass('validate[required]').attr('placeholder','$0.00');
				 data.form.find('input[name="price"]').addClass('validate[required,custom[number]]').attr('placeholder','$0.00');
				 
                data.form.validationEngine();
				$('#Edit-TradeID').parents('.jtable-input-field-container').hide();
				$('#Edit-Cost').parents('.jtable-input-field-container').hide();
				$('#Edit-TradeID').val($("#currentTradeId").val());
			},
            //Validate form when it is being submitted
            formSubmitting: function (event, data) {
                return data.form.validationEngine('validate');
            },
            //Dispose validation logic when form is closed
            formClosed: function (event, data) {
                data.form.find('textarea[name="work_description"]').removeClass('validate[required]');
                data.form.find('input[name="qty"]').removeClass('validate[required,custom[number]]');
                data.form.find('input[name="price"]').removeClass('validate[required,custom[number]]');
                data.form.find('input[name="Cost"]').removeClass('validate[required]');
				data.form.validationEngine('hide');
            }
		});
		
		//tabs refresh and active to new one 
		$('#trade_tabs').tabs("refresh");
		$('#trade_tabs').tabs("option", "active", -1);
		$('#trade_tabs').tabs({
			activate: function (event, ui) {
				var activeId=$('a[href="#'+ui.newPanel[0].id+'"]').parent().data('id');
				$("#currentTradeId").empty();
				$("#currentTradeId").val(activeId);
				$('#Edit-TradeID').val($("#currentTradeId").val());
			}
		});
		
		//close pop up
		setTimeout(function(){
			$('#example-content').modal('hide');
			$.ajax({
				type:'post',
				url:'<?php echo site_url('slam/addLabourInfo')?>',
				datatype:'text/html',
				data:{TradeID:$("#currentTradeId").val(),posttype:'blank'}
			});
		},100);
   });
	$('#trade_tabs').tabs({
		activate: function (event, ui) {
			
		}
	}).addClass('ui-tabs-vertical ui-helper-clearfix');
	
	//price format method
	function CurrencyFormatted(amount){
		var i = parseFloat(amount);
		if(isNaN(i)) { i = 0.00; }
		var minus = '';
		if(i < 0) { minus = '-'; }
		i = Math.abs(i);
		i = parseInt((i + .005) * 100);
		i = i / 100;
		s = new String(i);
		if(s.indexOf('.') < 0) { s += '.00'; }
		if(s.indexOf('.') == (s.length - 2)) { s += '0'; }
		s = minus + s;
		return s;
	}
	var tradesScope="<?php echo $tradesScope?>";
	if(tradesScope!=''){
	arr = tradesScope.split(',');
	j=1;
	for(i=0; i < arr.length; i++)
	{
		arr[i]=$.trim(arr[i]);
		var tradename=$('#trade_'+arr[i]).find('span').text();
		var tradeLeftCategoryClass=tradename.toLowerCase();
		if(tradeLeftCategoryClass.indexOf('/') > 0){
			tradeLeftCategoryClass=tradeLeftCategoryClass.split("/")[0];
		}
		LASTTABLEID='a_'+j;
		j++;
		if(LASTTABLEID=='a_1'){
			$("#trade_tabs ul").show();
		}
		$("#trade_tabs ul").append('<li class="'+tradeLeftCategoryClass+'" data-id="'+arr[i]+'"> <a href="#'+LASTTABLEID+'"><span></span><i>'+tradename+'</i><b class="deleteTradeJob">x</b></a> </li>');   
		$("#trade_tabs").append("<div id='"+LASTTABLEID+"'></div>");
		$("#currentTradeId").remove();
		$("#trade_tabs").after("<input type='hidden' id='currentTradeId' value='"+arr[i]+"'/>");
		//jtable dynamic
		$('#'+LASTTABLEID).jtable({
			//title: 'Table of people',
			actions: {
				listAction: BASEURL+'slam/labourList/'+arr[i],
				createAction: '<?php echo site_url('slam/addLabourInfo')?>',
				updateAction: '<?php echo site_url('slam/editSCope')?>',
				deleteAction: '<?php echo site_url('slam/delete')?>'
			},
			fields: {
				ID: {
					key: true,
					create: false,
					edit: false,
					list: false
				},
				SlamID: {
					visibility: 'hidden',
					title: 'Slam Id',
					width: '40%',
					edit:false,
					create: false
				},
				TradeID: {
					visibility: 'hidden',
					title: 'Trade Id',
					width: '20%',
					edit:false
				},
				work_description: {
					title: 'Work Description',
					width: '20%',
					type: 'textarea'
				},
				qty: {
					title: 'Qty',
					width: '20%',
				},
				Type: {
					visibility: 'hidden',
					title: 'Type',
					width: '20%',
					edit: false,
					create:false
				},
				price: {
					title: 'Price($)',
					width: '30%',
				},
				Cost: {
					title: 'Total($)',
					width: '20%'
				}
			},
			recordsLoaded: function (event, data) {
				console.log(data.records);
				if(data.records!=null){
					for(i=0;i<data.records.length;i++){
						if(data.records[i].Cost!=null){
							ESTIMATEDTOTAL=ESTIMATEDTOTAL+parseFloat(data.records[i].Cost);
						}
					}
					$('.material_estimate_span').show().text("($"+CurrencyFormatted(ESTIMATEDTOTAL)+")");
				}
			},
			rowInserted: function (event, data) { 
				console.log(data);
				if(data.isNewRow==true){
					ESTIMATEDTOTAL=ESTIMATEDTOTAL+parseFloat(data.record.Cost);
					$('.material_estimate_span').show().text("($"+CurrencyFormatted(ESTIMATEDTOTAL)+")");
				}
			},
			rowUpdated:function (event, data) { 
				console.log(data);
				ESTIMATEDTOTAL=ESTIMATEDTOTAL+parseFloat(data.record.Cost)-ESTIMATEDTOTALDEC;
				$('.material_estimate_span').show().text("($"+CurrencyFormatted(ESTIMATEDTOTAL)+")");
				
			},
			recordDeleted:function (event, data) { 
				ESTIMATEDTOTAL=ESTIMATEDTOTAL-parseFloat(data.record.Cost);
				$('.material_estimate_span').show().text("($"+CurrencyFormatted(ESTIMATEDTOTAL)+")");
			},
			formCreated: function(event, data) {
				if(typeof data.record!='undefined'){
					if(data.record.Cost!=''){
						ESTIMATEDTOTALDEC=data.record.Cost;
					}
					
				}
				
				data.form.find('textarea[name="work_description"]').addClass('validate[required]').attr('placeholder','Please enter description');
                data.form.find('input[name="qty"]').addClass('validate[required,custom[number]]').attr('placeholder','0.00');
                data.form.find('input[name="Cost"]').addClass('validate[required]').attr('placeholder','$0.00');
				 data.form.find('input[name="price"]').addClass('validate[required,custom[number]]').attr('placeholder','$0.00');
				 
                data.form.validationEngine();
				$('#Edit-TradeID').parents('.jtable-input-field-container').hide();
				$('#Edit-Cost').parents('.jtable-input-field-container').hide();
				$('#Edit-TradeID').val($("#currentTradeId").val());
			},
            //Validate form when it is being submitted
            formSubmitting: function (event, data) {
                return data.form.validationEngine('validate');
            },
            //Dispose validation logic when form is closed
            formClosed: function (event, data) {
                data.form.find('textarea[name="work_description"]').removeClass('validate[required]');
                data.form.find('input[name="qty"]').removeClass('validate[required,custom[number]]');
                data.form.find('input[name="price"]').removeClass('validate[required,custom[number]]');
                data.form.find('input[name="Cost"]').removeClass('validate[required]');
				data.form.validationEngine('hide');
            }
		});
		$('#'+LASTTABLEID).jtable('load');
		$('#trade_tabs').tabs("refresh");
		$('#trade_tabs').tabs("option", "active", -1);
		
	}
	}else{
		$('#example-content').modal('show');
	}
	$('#trade_tabs').tabs({
			activate: function (event, ui) {
				var activeId=$('a[href="#'+ui.newPanel[0].id+'"]').parent().data('id');
				$("#currentTradeId").empty();
				$("#currentTradeId").val(activeId);
				$('#Edit-TradeID').val($("#currentTradeId").val());
			}
	});
	
	//delete trade 
	$(document).on('click','.deleteTradeJob',function(){
		var deleteTradeId=$(this).parents('.ui-state-default').data('id');
		$.post( BASEURL+"slam/deleteTradeLabour/"+deleteTradeId, function( data ) {
			location.reload();
		});
		
	});
	
	//change estimate pop up
	$(document).on('click','.changeEstimateSlam',function(){
		$('#estimate-update').modal('show');
	});
	
	//update estimate
	$('.btn-estimate').click(function(){
		var estimate=$('#estimate-update-txt').val();
		var slamId=$('#estimate-slam-id').val();
		$.ajax({
			type:'post',
			url:'<?php echo base_url()?>slam/updateEstimate',
			datatype:'text/html',
			data:{slamId:slamId,estimate:estimate},
			success:function(response){
				if(response){
					$('#estimate-update-txt').val(response);
					$('.changeEstimateSlam').text('($'+response+')');
					$('#estimate-update').modal('hide');
				}
			}
			
			
		});
	});
	
	
	
	
});

	/*function openPrintWindow(url, name, specs) {
		var printWindow = window.open(url, name, specs); 
		var printAndClose = function () { 
			if (printWindow.document.readyState == 'complete') {   
				clearInterval(sched);   
			}   
		}     
	  var sched = setInterval(printAndClose, 500);   
   };*/
   
	//purchase order section
	function work_order(){
		var id=$('#currentTradeId').val();
		openPrintWindow('<?php echo base_url()?>slam/work_order/'+id+'/?print=yes', "to_print", "scrollbars=yes,width=1600,height=1600,_blank");
		//window.location.href="<?php echo base_url()?>slam/purchase_order/"+id+"/?print=yes";
	}
</script>