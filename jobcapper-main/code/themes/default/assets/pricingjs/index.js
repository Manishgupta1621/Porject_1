/*
 * Function Name : DownGradePlan
 * Description: For Downgrade of subscription
 */
if(1) {
    //document.location.href == "https://jobcapper.com/pricing"
	
	function DownGradePlan() {
        var PlanID = $("#downGradePlanID").val();

        if (PlanID == '') {
            alert("Please select plan");
            return false;
        }
        var userUsedKeys = userUsedKeys;
        var TotalKeys = userTotalKeys;
        if (parseInt($("#keys_jc_bx").val()) <= parseInt(userUsedKeys)) {
            alert("You own " + userUsedKeys + "/" + TotalKeys + " keys.  Please remove a user key from your chain to downgrade")
            return false;
        }

        if (confirm("Are you sure you want to downgrade Plan ?")) {
            $.ajax({
                type: "POST",
                url: getBaseUrl + "pricing/downgrade",
                data: {PlanID: PlanID},
                dataType: "json",
                success: function (resp) {
                    if (resp == '1') {

                        window.location.href = getBaseUrl + "pricing/paymentconfirmation";
                    }

                }
            });

        }


    }

    /*
     * Function Name :
     * Description: Slider Range for plans
     */
    $(function () {

      $("#keys_jc_bx").slideUp(); // added by pardip
      $("#location_jc_bx").slideUp(); // added by pardip
      $(".customKeys").text("0");
      $(".customLocations").text("1");
      $("#duetoday").hide(); // added by pardip
      $("#grandTotal").hide(); // added by pardip
      $("#monthlyAmount").html("Monthly Charges : " + "$25"); // added by pardip
	  $("#paid-job-bussiness").hide();

/*
      if(lastSubscriotionPlanPrice >= 100) {
          $(".profuserplan").css("display", "none");
      } else {
          $(".profuserplan").css("display", "block");
      }
*/


    $(".scheme_blocks").click(function(){
      cslider.slider("value",$(this).attr("data-priceBox"));
    })
      var cslider=  $("#slider").slider({
            range: "min",
            min: 1,
            step: 1,
            value: 1,
            max: plans.length,

            slide: function (event, ui) {
                sliderUpdate(event, ui);
            },
            change: function (event, ui) {
				sliderUpdate(event, ui);
                /*currentplan = plans[ui.value - 1];

                if (currentplan == 4) {
                    $("#keylocationBox").show();
                }
                var userSubscriptionPlanprice = myObj[currentplan]['price'];
                var lastSubscriotionPlanPrice = lastSubscriotionPlanPrice;

                $("#PaymentSection").show();
                $(".payed_details .main_title").show();
                $("#downGradePlanID").val('');
                var cal_days_in_month = cal_days_in_month;
                var numberofDaysLeft = numberofDaysLeft;

                if (userSubscriptionPlanprice > lastSubscriotionPlanPrice) {
                    console.log(lastSubscriotionPlanPrice+"1");
                    userSubscriptionPlanprice = userSubscriptionPlanprice - lastSubscriotionPlanPrice;
                    userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);

                } else if (lastSubscriotionPlanPrice > userSubscriptionPlanprice) {
                  console.log(lastSubscriotionPlanPrice+"2");
                    $("#PaymentSection").hide();
                    userSubscriptionPlanprice = '0.00';
                    $("#DownGradeSection").show();
                    $(".payed_details .main_title").hide();
                    $("#downGradePlanID").val(currentplan);

                } else {
                    userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);
                }


                $("#key-location-amount-jc").html(myObj[currentplan]['price']);
                $("#ProductPlanID").val(currentplan);

                $("#PaymentInfo").html("Total Amount : $" + userSubscriptionPlanprice);
                var UserID = userID;
                CustomPaypalField = UserID + "|" + currentplan;
                $("#paypalSubscriptionAmount").val(userSubscriptionPlanprice);
                $("#SubscriptionAmount").val(userSubscriptionPlanprice);
                $("#paypalCustom").val(CustomPaypalField);*/
            }
        });
		
		function pricingUpdate(upgradePlan){
			var key_val = $("#keys_jc_bx").val().trim();
			
            var location_val = $("#location_jc_bx").val().trim();
			 $("#KeyValue").val(key_val);
            $("#LocationValue").val(location_val);
			if(upgradePlan==2){ var monthlyAmount=25; }
			else if(upgradePlan==3){ var monthlyAmount=50; }
			else if(upgradePlan==4){ 
				var monthlyAmount=100+(key_val*10)+(location_val*25);
				
			}
			$('#monthlyAmount').text(monthlyAmount);
			$('#hiddenTotalAmount').val(monthlyAmount);
			$("#duetoday").css("display", "none");
			$('#BillingSection').hide();
			$('#paid-job-bussiness').hide();
			$('#DownGradeSection').show();
			if(monthlyAmount>userSubscriptionPrice){
				$("#duetoday").css("display", "block");
				$('#BillingSection').show();
				$('#paid-job-bussiness').show();
				$('#DownGradeSection').hide();
				var dueTodayMonth=(monthlyAmount-userSubscriptionPrice)*daysLeftCurrentMonth/30;
				$('#duetodayamount').text(parseFloat(dueTodayMonth).toFixed(2));
				
				
			}
			
			
			
		}
		function sliderUpdate(event, ui) {
                currentplan = plans[ui.value - 1];
				//updateSliderPlan(userSubscriptionPlanNumber);
				
				
				pricingUpdate(currentplan);
				if(currentplan != 4){
					$("#keys_jc_bx").add("#location_jc_bx").slideUp();

					if(currentplan == 2) {           
						$(".customKeys").text("0");
						$(".customLocations").text("1");
					//	$("#monthlyAmount").html("Monthly Charges : " + "$25");
						$("#plansId").val("2");
                	} else if(currentplan == 3) {
						$(".customKeys").text("3");
						$(".customLocations").text("1");
					//	$("#monthlyAmount").html("Monthly Charges : " + "$50");
						$("#plansId").val("3");
                	} 
				
				} else {

                    $("#keys_jc_bx").add("#location_jc_bx").slideDown();
                    $(".customKeys").text("10");
                    $(".customLocations").text("1");
                    $("#duetoday").show();
                    //  $("#monthlyAmount").html("Monthly Charge : $100");
                    //  $("#duetoday").html("Due Today : $100");
                    $("#plansId").val("4");
                    if(lastSubscriotionPlanPrice == 0) {
                        $("#monthlyAmount").html("Monthly Charge : $100");
                        $("#duetoday").css("display", "none");
                    } else if(lastSubscriotionPlanPrice >= 100) {
                        $(".profuserplan").css("display", "none");
                    } else if(lastSubscriotionPlanPrice == 25) {
                      if(currentplan == 2) {
                        totalAmt = (parseFloat(lastSubscriotionPlanPrice) - parseFloat(25));
                      } else if(currentplan == 3) {
                        totalAmt = (parseFloat(lastSubscriotionPlanPrice) - parseFloat(50));
                      } else if(currentplan == 4) {
                        totalAmt = (parseFloat(lastSubscriotionPlanPrice) - parseFloat(100));
                      }
                      //$("#duetoday").html("Due Today : $" + totalAmt);
						calculateDueToday(true);
                      $("#paypalSubscriptionAmount").val(totalAmt);
                      $("#SubscriptionAmount").val(totalAmt);
                      $("#paypalCustom").val(totalAmt);
                    } else if(lastSubscriotionPlanPrice == 50) {

                      if(currentplan == 2) {
                        totalAmt = (parseFloat(lastSubscriotionPlanPrice) - parseFloat(25));
                      } else if(currentplan == 3) {
                        totalAmt = (parseFloat(lastSubscriotionPlanPrice) - parseFloat(50));
                      } else if(currentplan == 4) {
                        totalAmt = (parseFloat(lastSubscriotionPlanPrice) - parseFloat(100));
                      }
                      //$("#duetoday").html("Due Today : $" + totalAmt);
						calculateDueToday(true)
                      $("#paypalSubscriptionAmount").val(totalAmt);
                      $("#SubscriptionAmount").val(totalAmt);
                      $("#paypalCustom").val(totalAmt);
                    }

                  //calculationDefaultLoad();

                }
                var userSubscriptionPlanprice = myObj[currentplan]['price'];
                $("#PaymentSection").show();
                $("#DownGradeSection").hide();
                $(".payed_details .main_title").show();
                $("#downGradePlanID").val('');
                var currentPrice = currentPrice;
                var cal_days_in_month = cal_days_in_month;
                var numberofDaysLeft = numberofDaysLeft;
                if (userSubscriptionPlanprice > lastSubscriotionPlanPrice) {

                    userSubscriptionPlanprice = userSubscriptionPlanprice - lastSubscriotionPlanPrice;
                    userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);

                } else if (lastSubscriotionPlanPrice > userSubscriptionPlanprice) {
                    
                    userSubscriptionPlanprice = '0.00';
                    $("#PaymentSection").hide();
                    $("#DownGradeSection").css({"display": "block !important"});
                    $(".payed_details .main_title").hide();
                    $("#downGradePlanID").val(currentplan);
                    $("#DownGradeSection").show();
                } else {
                    userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);
                }

                $("#key-location-amount-jc").html(myObj[currentplan]['price']);
                $("#ProductPlanID").val(currentplan);
                $("#PaymentInfo").html("Total Amount : $" + userSubscriptionPlanprice);
                var UserID = userID;
                CustomPaypalField = UserID + "|" + currentplan;
                $("#paypalSubscriptionAmount").val(userSubscriptionPlanprice);
                $("#SubscriptionAmount").val(userSubscriptionPlanprice);
                $("#paypalCustom").val(CustomPaypalField);
            }
		
		function updateSliderPlan(currentPlan){
			var width='';
			switch(currentPlan){
				case '2':
				width='0%';
				price=0;
				break;
				case '3':
				width='50%';
				price=50;
				break;
				case '4':
				width='100%';
				price=100;
				break;
			}
			var left=width;
			$('div.ui-slider-range.ui-widget-header.ui-corner-all.ui-slider-range-min').css('width',width);
			$('span.ui-slider-handle.ui-state-default.ui-corner-all').css({'width':width,'left':left});
		}
        $("#keys_jc_bx").keyup(function () {

            //console.log(lastSubscriotionPlanPrice);

            //key_val = $("#keys_jc_bx").val().trim();
           // location_val = $("#location_jc_bx").val().trim();
			pricingUpdate(4);
			/*
            if(lastSubscriotionPlanPrice > 0) {
                var calculationsData = calculations(key_val, location_val);
                var paymentTotal = parseInt(calculationsData.monthlyCharge) + parseInt(calculationsData.proratingAmount);

                //Setting amount for payment methods
                $("#paypalSubscriptionAmount").val(paymentTotal);
                $("#SubscriptionAmount").val(paymentTotal);
                $("#paypalCustom").val(paymentTotal);

                // // Calculation result
                $("#monthlyAmount").show().html("Monthly Charge : $" + parseFloat(calculationsData.monthlyCharge).toFixed(2));
                $("#duetoday").show()
				//.html("Due Today : $" + parseFloat(calculationsData.proratingAmount).toFixed(2));
                calculateDueToday(true);
				//$("#grandTotal").html("Grand Total : $" + grandTotals.toFixed(2));
            } else {
                var freeUsersData = calculateFreeUser(key_val, location_val, currentplan);
                console.log(freeUsersData.monthlyCharge);
                // // Calculation result
                $("#monthlyAmount").show().html("Monthly Charge : $" + parseFloat(freeUsersData.monthlyCharge).toFixed(2));

                //Setting amount for payment methods
                $("#paypalSubscriptionAmount").val(freeUsersData.monthlyCharge);
                $("#SubscriptionAmount").val(freeUsersData.monthlyCharge);
                $("#paypalCustom").val(freeUsersData.monthlyCharge);
            }*/


        });

        $("#location_jc_bx").keyup(function () {
			pricingUpdate(4);
			
            /*location_val = $("#location_jc_bx").val().trim();
            key_val = $("#keys_jc_bx").val().trim();

            var calculationsData = calculations(key_val, location_val);
            var paymentTotal = parseInt(calculationsData.monthlyCharge) + parseInt(calculationsData.proratingAmount);

             if(lastSubscriotionPlanPrice > 0) {
                var calculationsData = calculations(key_val, location_val);
                var paymentTotal = parseInt(calculationsData.monthlyCharge) + parseInt(calculationsData.proratingAmount);

                //Setting amount for payment methods
                $("#paypalSubscriptionAmount").val(paymentTotal);
                $("#SubscriptionAmount").val(paymentTotal);
                $("#paypalCustom").val(paymentTotal);

                // // Calculation result
				calculateDueToday(true);
                $("#monthlyAmount").html("Monthly Charge : $" + parseFloat(calculationsData.monthlyCharge).toFixed(2));
               // $("#duetoday").html("Due Today : $" + parseFloat(DueToday).toFixed(2)) ;//parseFloat(calculationsData.proratingAmount).toFixed(2));
                //$("#grandTotal").html("Grand Total : $" + grandTotals.toFixed(2));
            } else {
                var freeUsersData = calculateFreeUser(key_val, location_val, currentplan);
                console.log(freeUsersData.monthlyCharge);
                // // Calculation result
                $("#monthlyAmount").show().html("Monthly Charge : $" + parseFloat(freeUsersData.monthlyCharge).toFixed(2));

                //Setting amount for payment methods
                $("#paypalSubscriptionAmount").val(freeUsersData.monthlyCharge);
                $("#SubscriptionAmount").val(freeUsersData.monthlyCharge);
                $("#paypalCustom").val(freeUsersData.monthlyCharge);
            }*/
        });

    });

        var  calculations = function(key_val, location_val) {
            if(location_val == "" && key_val == "") {
               
                location_val = 0;
                key_val = 0;
            } else if(location_val == 0 && key_val == 0) {
                key_val = 0;
                location_val = 0;
            } else if(location_val > 0 && key_val == "") {
                
                key_val = 0;
                location_val = location_val;
            } else if(key_val > 0 && location_val == "") {
                
                key_val = key_val;
                location_val = 0;
            } else if(location_val > 0 && key_val > 0 ) {
                
                key_val = key_val;
                location_val = location_val;
            }


            // Count keys for price calculation

            keys = parseFloat(key_val) * parseInt(priceKey); // calculating keys price
            locations = parseFloat(location_val) * parseInt(priceLocation); // calculating locations price

            //  Calculating monthly subscription price
            var monthlyAmount = parseInt(basePrice) + keys + locations // calculating monthly price
            $("#KeyValue").val(key_val);
            $("#LocationValue").val(location_val);

            // calculation for due date
            var key = parseFloat(key_val) * parseInt(priceKey); // calculating keys price for due today
            var location = parseFloat(location_val) * parseInt(priceLocation); // calculating locations price for due today

            // calculate total amount according number of left days
            if(currentplan == 2) {
                currentplan = 25;
            } else if(currentplan == 3) {
                currentplan = 50;
            } else if(currentplan == 4) {
                currentplan = 100;
            }

            var keysLocation = parseFloat(key) + parseFloat(location) + (parseFloat(currentplan) - parseFloat(lastSubscriotionPlanPrice)) * parseFloat(numberofDaysLeft) / 30;
           
            return data = {
                proratingAmount : keysLocation,
                monthlyCharge : monthlyAmount
            }


        }

        var calculateFreeUser = function(key_val, location_val, currentplan) {


            if(location_val == "" && key_val == "") {
                
                location_val = 0;
                key_val = 0;
            } else if(location_val == 0 && key_val == 0) {
                key_val = 0;
                location_val = 0;
            } else if(location_val > 0 && key_val == "") {
                
                key_val = 0;
                location_val = location_val;
            } else if(key_val > 0 && location_val == "") {
               
                key_val = key_val;
                location_val = 0;
            } else if(location_val > 0 && key_val > 0 ) {
               
                key_val = key_val;
                location_val = location_val;
            }

            // calculate total amount according number of left days
            if(currentplan == 2) {
                currentplan = 25;
            } else if(currentplan == 3) {
                currentplan = 50;
            } else if(currentplan == 4) {
                currentplan = 100;
            }

            // calculation for due date
            var key = parseInt(key_val) * parseInt(priceKey); // calculating keys price for due today
            var location = parseInt(location_val) * parseInt(priceLocation); // calculating locations price for due today

            var keysLocationCurrentPlan = parseFloat(key) + parseFloat(location) + parseFloat(currentplan);
            return freeChargeData = {
                monthlyCharge : keysLocationCurrentPlan
            }
        }




    //
    var calculationDefaultLoad = function() {
      var location_val = $("#location_jc_bx").val();
      var key_val = $("#keys_jc_bx").val();

      // Count keys for price calculation
      var keys = parseInt(key_val) * parseInt(priceKey); // calculating keys price
      var locations = parseInt(location_val) * parseInt(priceLocation); // calculating locations price

      //  Calculating monthly subscription price
      var monthlyAmount = parseInt(basePrice) + keys + locations // calculating monthly price

      $("#KeyValue").val(key_val);
      $("#LocationValue").val(location_val);

      // calculation for due date
      var key = parseInt(key_val) * parseInt(priceKey); // calculating keys price for due today
      var location = parseInt(location_val) * parseInt(priceLocation); // calculating locations price for due today

      // calculate total amount according number of left days
      TotalAmount = parseInt(key) + parseInt(location) * parseInt(numberofDaysLeft) / 30;
      TotalAmount = TotalAmount.toFixed(2);

      // Grand Total
      var grandTotals = parseInt(TotalAmount) + parseInt(monthlyAmount);

      // Setting amount for payment methods
      $("#paypalSubscriptionAmount").val(grandTotals);
      $("#SubscriptionAmount").val(grandTotals);
      $("#paypalCustom").val(grandTotals);

      // Calculation result
      $("#monthlyAmount").html("Monthly Charge : $" + monthlyAmount);
      $("#duetoday").html("Due Today : $" + grandTotals.toFixed(2));
    }

    /*
     * Function Name :
     * Description:
     */
    $(function () {
        var appendthis = ("<div class='modal-overlay js-modal-close'></div>");
        $('a[data-modal-id]').click(function (e) {

            e.preventDefault();
            $("body").append(appendthis);
            $(".modal-overlay").fadeTo(500, 0.7);
            //$(".js-modalbox").fadeIn(500);
            var modalBox = $(this).attr('data-modal-id');
            $('#' + modalBox).fadeIn($(this).data());
        });

        $(".js-modal-close, .modal-overlay").click(function () {
            $(".modal-box, .modal-overlay").fadeOut(500, function () {
                $(".modal-overlay").remove();
            });

        });

        $(window).resize(function () {
            $(".modal-box").css({
                top: ($(window).height() - $(".modal-box").outerHeight()) / 2,
                left: ($(window).width() - $(".modal-box").outerWidth()) / 2
            });
        });

        $(window).resize();

    });

    /*
     * Function Name : showPlan()
     * Description: List plans
     */
    function showPlan(val) {
        if (val == '6') {
            $("#custom-slider-jc-plan").slideUp('slow');
            var UserID = userID;
            CustomPaypalField = UserID + "|6";
            $("#paypalSubscriptionAmount").val(professional_user_plan_price);
            $("#paypalCustom").val(CustomPaypalField);
            //$("#custom-slider-jc-plan").hide();
        } else {
            if (planJsonKeyObject[val] == undefined) {
                //alert("Key is not exits");
                $("#slider").slider('value', "0");
                //return false;
            } else {
                $.map(plans, function (item, key) {
                    if (item == planJsonKeyObject[val]['ID'] && planJsonKeyObject[val]['ID'] != undefined) {
                        $("#slider").slider('value', key);
                    }
                });
            }


        }
    }

    /*
     * Function Name : setCustomValue()
     * Description:
     */
    function setCustomValue() {
        var UserID = userID;
        var userRolePlanID = '0';
        var keyLimitPlanID = '0';
        var LocationPlanID = '0';
        userRolePlanID = $('.active-plan').attr("data-productID");
        LocationPlanValue = $("input[name=Locationlimit]:checked").val();
        keyLimitPlanValue = $("input[name=keylimit]:checked").val();

        if (LocationPlanValue != undefined && LocationPlanValue != "") {

            LocationPlanID = LocationPlanValue;
        }
        if (keyLimitPlanValue != undefined && keyLimitPlanValue != "") {
            keyLimitPlanID = keyLimitPlanValue;
        }

        CustomPaypalField = UserID + "|" + userRolePlanID + "|" + keyLimitPlanID + "|" + LocationPlanID;

        var PlanPriceText = $('.active-plan').find('h1').text();
        keyPriceValue = getkeyPrice();
        LocationPrice = getLocationPrice();
        if (PlanPriceText == '') {
            PlanPrice = '0';
        } else {
            PlanPrice = PlanPriceText.replace("$", "");
        }
        var TotalPrice = parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
        $("#paypalSubscriptionAmount").val(TotalPrice);
        $("#paypalCustom").val(CustomPaypalField);

    }

    /*
     * Function Name : getkeyPrice()
     * Description:
     */
    function getkeyPrice() {

        var $KeySubscription = $('input[name=keylimit]:checked');
        var KeyPriceID = $KeySubscription.attr('id');
        var KeyPrice = '0';

        if (KeyPriceID != undefined) {
            KeyPrice = KeyPriceID.replace("keyLimit-", "");
        }

        if (KeyPrice == 'custom_package_key_limit') {
            var CustomtotalKeyPrice = '0.00';
            var custom_key_price = $('#custom_key_price').val();
            if (custom_key_price != "") {
                var DEFAULT_ONE_KEY_PRICE = parseInt(DEFAULT_ONE_KEY_PRICE, 10);
                CustomtotalKeyPrice = DEFAULT_ONE_KEY_PRICE * parseInt(custom_key_price, 10);

            }
            KeyPrice = CustomtotalKeyPrice;
        }
        return KeyPrice;
    }

    /*
     * Function Name : getLocationPrice()
     * Description:
     */
    function getLocationPrice() {
        var $LocationSubscription = $('input[name=Locationlimit]:checked');
        var LocationPriceID = $LocationSubscription.attr('id');
        var LocationPrice = '0';
        if (LocationPriceID != undefined) {
            LocationPrice = LocationPriceID.replace("Location-", "");
        }

        if (LocationPrice == 'custom_package_location_limit') {
            var CustomtotalLocationPrice = '0.00';
            var custom_location_price = $('#custom_location_user').val();
            if (custom_location_price != "") {
                var DEFAULT_ONE_LOCATION_PRICE = parseInt(DEFAULT_ONE_LOCATION_PRICE, 10);
                CustomtotalLocationPrice = DEFAULT_ONE_LOCATION_PRICE * parseInt(custom_location_price, 10);

            }
            LocationPrice = CustomtotalLocationPrice;
            // do something
        }
        return LocationPrice;

    }

    /*
     * Function Name :
     * Description:
     */
    $(document).ready(function () {
        	$('#slider .ui-slider-range').css('transition', '1s');
			$('#silder span.ui-slider-handle').css('transition', '1s');

		$(".number_only").keypress(function (e) {
            //if the letter is not digit then display error and don't type anything
            if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                return false;
            }
        });
		
        showPlan(selectedPlan);
        var keyLimit = '';
        $(function () {
            $(".keylimit").click(function () {
                keyLimit = $("input[name=keylimit]:checked").val();
                $("#KeyLimitPlanID").val(keyLimit);
                var PlanPriceText = $('.active-plan').find('h1').text();
                keyPriceValue = getkeyPrice();
                LocationPrice = getLocationPrice();
                if (PlanPriceText == '') {
                    PlanPrice = '0';
                } else {
                    PlanPrice = PlanPriceText.replace("$", "");
                }
                PlanPrice = PlanPrice.replace("$", "");
                var TotalPrice = parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
                $("#PaymentInfo").html("Total Amount : $" + TotalPrice);
                setCustomValue();
            });
            $(".Locationlimit").click(function () {
                LocationLimit = $("input[name=Locationlimit]:checked").val();
                $("#LocationLimitPlanID").val(LocationLimit);
                var PlanPriceText = $('.active-plan').find('h1').text();
                keyPriceValue = getkeyPrice();
                LocationPrice = getLocationPrice();
                if (PlanPriceText == '') {
                    PlanPrice = '0';
                } else {
                    PlanPrice = PlanPriceText.replace("$", "");
                }
                var TotalPrice = parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
                $("#PaymentInfo").html("Total Amount : $" + TotalPrice);
                setCustomValue();
            });

        });
        var creditCardNumber = $("#creditCardNumber").val();
        $('.calcPlan').click(function (e) {
            var PlanID = $(this).attr("data-productID");
            $("#ProductPlanID").val(PlanID);
        });
        $('.job-paid-plan').click(function (e) {
            var UserID = userID;
            var RegisrationPage = RegisrationPage;

            if (UserID == '') {
                window.location.href = urlRedirection;
            }

            if (RegisrationPage == '1') {
                window.location.href = urlRedirection;
            }
            e.preventDefault();
            var keyPrice = '0';
            var LocationPrice = '0';
            var id = $(this).find('.pricing-cost').find('h5').text();
            var PlanPrice = $(this).find('.pricing-cost').find('h1').text();
            keyPriceValue = getkeyPrice();
            LocationPrice = getLocationPrice();
            PlanPrice = PlanPrice.replace("$", "");
            var TotalPrice = parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
            $("#PaymentInfo").html("Total Amount : $" + TotalPrice);

            if (id == 'LIGHT USER' || id == 'Light User' || id == 'LITE USER' || id == 'Lite User') {
                if (confirm("Are you sure you want to join as Free user?")) {
                    window.location.href = "<?php echo base_url()?>signup/freeuser";
                }
            } else {

                $('.job-paid-plan').find('.pricing-cost').removeClass('active-plan');
                $(this).find('.pricing-cost').addClass('active-plan');
                $('.payed_details .main_title').show();
            }
            setCustomValue();

        });
        $('#job-payment-with-credit').click(function () {
            $('#DoDirectPaymentForm').show();
            $('#frm_paypal_ipn').hide();
        });

        $('#SelectOptionPackage').click(function () {
            keyLimit = $("input[name=keylimit]:checked").val();
            $("#KeyLimitPlanID").val(keyLimit);
            var PlanPriceText = $('.active-plan').find('h1').text();
            keyPriceValue = getkeyPrice();
            LocationPrice = getLocationPrice();
            if (PlanPriceText == '') {
                PlanPrice = '0';
            } else {
                PlanPrice = PlanPriceText.replace("$", "");
            }
            PlanPrice = PlanPrice.replace("$", "");
            var TotalPrice = parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
            $("#PaymentInfo").html("Total Amount : $" + TotalPrice);
            setCustomValue();

            if ($("#Location-custom_package_location_limit").prop("checked")) {
                $("#display_custom_Location_package").html('$' + LocationPrice + ' (' + $("#custom_location_user").val() + ' ' + ' Locations)');
            } else {
                $("#display_custom_Location_package").html($('.Locationlimit:radio:checked').next('label:first').html());

            }

            if ($("#keyLimit-custom_package_key_limit").prop("checked")) {
                $("#display_custom_key_package").html('$' + keyPriceValue + ' (' + $("#custom_key_price").val() + ' ' + ' Keys)');
            } else {

                $("#display_custom_key_package").html($('.keylimit:radio:checked').next('label:first').html());


            }

            $(".modal-box, .modal-overlay").fadeOut(500, function () {
                $(".modal-overlay").remove();
            });

        });


        $('#job-payment-with-banking').click(function () {
            $('#DoDirectPaymentForm').hide();
            $('#frm_paypal_ipn').hide();
        });
        $('#job-payment-with-paypal').click(function () {

            $('#DoDirectPaymentForm').hide();
            $('#frm_paypal_ipn').show();
        });
        if (creditCardNumber != "") {
            //$('#DoDirectPaymentForm').show();
            $('.payed_details .main_title').show();
            //$('#job-payment-with-credit').attr('checked', true);
            $('#job-payment-with-paypal').attr('checked', false);

        }
    });

    /*
     * Function Name :
     * Description:
     */
    function generateCC() {
        var cc_number = new Array(16);
        var cc_len = 16;
        var start = 0;
        var rand_number = Math.random();
        switch (document.DoDirectPaymentForm.creditCardType.value) {
            case "Visa":
                cc_number[start++] = 4;
                break;
            case "Discover":
                cc_number[start++] = 6;
                cc_number[start++] = 0;
                cc_number[start++] = 1;
                cc_number[start++] = 1;
                break;
            case "MasterCard":
                cc_number[start++] = 5;
                cc_number[start++] = Math.floor(Math.random() * 5) + 1;
                break;
            case "Amex":
                cc_number[start++] = 3;
                cc_number[start++] = Math.round(Math.random()) ? 7 : 4;
                cc_len = 15;
                break;
        }
        for (var i = start; i < (cc_len - 1); i++) {
            cc_number[i] = Math.floor(Math.random() * 10);
        }

        var sum = 0;
        for (var j = 0; j < (cc_len - 1); j++) {
            var digit = cc_number[j];
            if ((j & 1) == (cc_len & 1)) digit *= 2;
            if (digit > 9) digit -= 9;
            sum += digit;
        }
        var check_digit = new Array(0, 9, 8, 7, 6, 5, 4, 3, 2, 1);
        cc_number[cc_len - 1] = check_digit[sum % 10];
        document.DoDirectPaymentForm.creditCardNumber.value = "";
        for (var k = 0; k < cc_len; k++) {
            document.DoDirectPaymentForm.creditCardNumber.value += cc_number[k];
        }
    }

    /*
     * Function Name : checkPayment()
     * Description:
     */
    function checkPayment() {

        var userUsedKeys = userUsedKeys;
        var TotalKeys = userTotalKeys;
        if (parseInt($("#keys_jc_bx").val()) <= parseInt(userUsedKeys)) {
            alert("You own " + userUsedKeys + "/" + TotalKeys + " keys.  Please remove a user key from your chain to downgrade")
            return false;
        }
        var creditCardNumber = $("#creditCardNumber").val();
        var creditCardType = $("#creditCardType").val();
        var first_name = $("#first_name").val();
        var last_name = $("#last_name").val();
        var cvv = $("#cvv").val();
        var last_name = $("#last_name").val();
        var customer_city = $("#customer_city").val();
        var customer_address = $("#customer_address").val();
        var customer_zip = $("#customer_zip").val();
        if (first_name == '') {
            alert("Please enter first name ");
            return false;

        }
        if (customer_address == '') {
            alert("Please enter address ");
            return false;

        }
        if (customer_city == '') {
            alert("Please enter city ");
            return false;

        }
        if (customer_zip == '') {
            alert("Please enter zip code ");
            return false;

        }


        if (last_name == '') {
            alert("Please enter last name");
            return false;

        }
        if (creditCardNumber == '') {
            alert("Please enter credit card number");
            return false;

        }
        if (creditCardType == '') {
            alert("Please select credit card type");
            return false;

        }
        if (cvv == '') {
            alert("Please enter cvv value");
            return false;

        }


        if ($("#ProductPlanID").val() == '') {
            alert("Please select Plan");
            return false;
        }
        return true;

    }

    /*
     * Function Name : checkPay()
     * Description:
     */
    function checkPay() {

        if ($("#paypalCustom").val() == '') {
            alert("Please select Plan");
            return false;
        }
        return true;

    }

    /*
     * Function Name : freeAccount()
     * Description:
     */
    function freeAccount() {
        if (confirm("Are you sure you want to continue with free account ?")) {
            return true;
        }
        return false;
    }

    /*
     * Function Name : calculatekeyPrice()
     * Description:
     */
    function calculatekeyPrice(key_val) {
        if (key_val != "" && key_val != "0") {
            var default_key_price = default_key_price;
            var cal_days_in_month = cal_days_in_month;
            var numberofDaysLeft = numberofDaysLeft;
            //default_key_price = default_key_price/cal_days_in_month*numberofDaysLeft;
            default_key_price = parseFloat(default_key_price).toFixed(2);

            var addtional_key_price = default_key_price * key_val;
            addtional_key_price = addtional_key_price.toFixed(2);
            return addtional_key_price;
        } else {
            return '0';
        }

    }

    /*
     * Function Name : calculateLocationPrice()
     * Description:
     */
    function calculateLocationPrice(location_val) {

        if (location_val != "" && location_val != "0") {
            var default_location_price = default_location_price;
            var cal_days_in_month = cal_days_in_month;
            var numberofDaysLeft = numberofDaysLeft;
            //default_location_price = default_location_price/cal_days_in_month*numberofDaysLeft;
            default_location_price = parseFloat(default_location_price).toFixed(2);
            var addtional_location_price = default_location_price * location_val;
            addtional_location_price = addtional_location_price.toFixed(2);
            return addtional_location_price;
        } else {
            return '0';
        }


    }
	
	// This function will take the base plan price and the number of extra keys and locations to determine the total monthly amount.
	function calculateMonthlyPrice(planprice, extrakeys, extralocations){
		keyprice = getkeyprice();
		locprice = getlocprice();
		
		return planprice + (extrakeys * keyprice) + (extralocations * locprice);
	}
	
	function calculateDueToday(update){
		currentMonthlyPrice = 0;
		keys = parseInt( $("#keys_jc_bx").val() )
		keys = (keys > 0 ? keys : 0) ;
		locs = parseInt( $("#location_jc_bx").val() )
		locs = (locs > 0 ? locs : 0) ;
		oldPrice = $('#subs_price').val()
		newPrice = calculateMonthlyPrice(100, keys, locs);
		daysInMonthlySubscription = parseInt($('#days_left').html()) % 30;
		totalAmt = (newPrice - oldPrice ) * daysInMonthlySubscription / 30 ;
		
		
		if(update){
		$("#duetodayamount").html(totalAmt.toFixed(2));	
		} else {
			return totalAmt;
		}
		
		
	}
	
	function getkeyprice(){ return 10; }
	function getlocprice(){ return 25; }
}
