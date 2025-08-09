<script type="text/javascript">

    $(document).ready(function () {

        $(document).on("click", ".open-AddDialog", function () {
            $("#PeopleType").val('');
            $("#FirstName").val('');
            $("#LastName").val('');
            $("#EmailAddress").val('');
            $("#Modal_InsuranceCompany").hide();
            $("#Person-Commission-Option").hide();
            var formtype = $(this).data('id');
            $(".modal-body #addtype").val(formtype);
            $("#myModalLabel").text('Add -' + formtype);
            $("#PeopleType").val(formtype);
            if (formtype == 'Salesperson') {
                $("#Person-Commission-Option").show();
            }
            if (formtype == 'InsuranceAdjustor') {
                $("#myModalLabel").text('Add - Insurance Adjustor');
                $(".modal-body #Modal_InsuranceCompany").show();
            }
        });

        $('#QuickAddSave').click(function () {
            var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
            var AddPeopleType = $("#addtype").val();
            var EmailAddress = $("#EmailAddress").val();
            var LastName = $("#LastName").val();
            var FirstName = $("#FirstName").val();
            var InsuranceCompany = '';
            if (AddPeopleType == 'InsuranceAdjustor') {
                var InsuranceCompany = $("#InsuranceCompany option:selected").val();
            }
            $('#FirstName').css('border-color', '');
            if (FirstName == '') {
                $('#FirstName').css('border-color', 'red');
                return false;
            }
            $('#LastName').css('border-color', '');
            if (LastName == '') {
                $('#LastName').css('border-color', 'red');
                return false;
            }
            $('#EmailAddress').css('border-color', '');
            if (EmailAddress != '' && !filter.test(EmailAddress)) {
                $('#EmailAddress').css('border-color', 'red');
                $("#EmailAddress").focus();
                return false;
            }
            $.ajax({
                type: "post",
                url: "<?php echo site_url('Jobs/addpeople'); ?>",
                data: {
                    FirstName: FirstName,
                    LastName: LastName,
                    EmailAddress: EmailAddress,
                    PeopleType: AddPeopleType,
                    InsuranceCompany: InsuranceCompany
                },



                data: $("#form-quick-add-person").serialize(),
                dataType: "json",
                success: function (data) {
                    if (AddPeopleType == 'Client') {
                        $('#client').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                    } else if (AddPeopleType == 'Salesperson') {
                        $('#sales_person').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                        sortSelectBoxOption('#sales_person', 'text', 'asc');
                        $('#sales_person').val(data)
                    } else if (AddPeopleType == 'Manager') {
                        $('#manager').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                        sortSelectBoxOption('#manager', 'text', 'asc');
                    } else {
                        $('#insurance').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                        sortSelectBoxOption('#insurance', 'text', 'asc');
                        $('#insurance').val(data)
                    }
                }
            });
            $('#myModal_1').modal('hide');
        });


        $('.QuickPeopleAddSave').click(function () {

            var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
            var AddPeopleType = $("#addtype").val();
            var EmailAddress = $("#EmailAddress").val();
            var LastName = $("#LastName").val();
            var FirstName = $("#FirstName").val();
            var InsuranceCompany = '';
            if (AddPeopleType == 'InsuranceAdjustor') {
                var InsuranceCompany = $("#InsuranceCompany option:selected").val();
            }
            $('#FirstName').css('border-color', '');
            if (FirstName == '') {
                $('#FirstName').css('border-color', 'red');
                return false;
            }
            $('#LastName').css('border-color', '');
            if (LastName == '') {
                $('#LastName').css('border-color', 'red');
                return false;
            }
            $('#EmailAddress').css('border-color', '');
            if (EmailAddress != '' && !filter.test(EmailAddress)) {
                $('#EmailAddress').css('border-color', 'red');
                $("#EmailAddress").focus();
                return false;
            }
            $.ajax({
                type: "post",
                url: "<?php echo site_url('Jobs/addpeople'); ?>",
                data: {
                    FirstName: FirstName,
                    LastName: LastName,
                    EmailAddress: EmailAddress,
                    PeopleType: AddPeopleType,
                    InsuranceCompany: InsuranceCompany
                },


                data: $("#form-quick-add-person").serialize(),
                dataType: "json",
                success: function (data) { //console.log(data);  alert();
                    if (AddPeopleType == 'Client') {
                        $('#client').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                    } else if (AddPeopleType == 'Salesperson') {
                        $('#sales_person').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                        sortSelectBoxOption('#sales_person', 'text', 'asc');
                        $('#sales_person').val(data)
                    } else if (AddPeopleType == 'Manager') {
                        $('#manager').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                        sortSelectBoxOption('#manager', 'text', 'asc');
                    } else {
                        $('#insurance').append($('<option>', {
                            value: data,
                            text: FirstName + ' ' + LastName,
                            selected: true,
                        }));
                        sortSelectBoxOption('#insurance', 'text', 'asc');
                        $('#insurance').val(data)
                    }
                }
            });
            $('#myModal_1').modal('hide');
        });


        //edit client address section modal 

        $('#QuickAddSaveClientAddress').click(function () {
            var AddressID = $("#AddressID").val();
            var AddressLine1 = $("#edit_address1").val();
            var AddressLine2 = $("#edit_address2").val();
            var City = $("#edit_city").val();
            var State = $("#edit_state").val();
            var Zip = $("#edit_zip").val();
            $('#edit_address1').css('border-color', '');
            $('#edit_city').css('border-color', '');
            $('#edit_state').css('border-color', '');
            $('#edit_zip').css('border-color', '');
            var errorcounter = 0;
            if (AddressLine1 == '') {
                $('#edit_address1').css('border-color', 'red');
                errorcounter++;
            }
            if (City == '') {
                $('#edit_city').css('border-color', 'red');
                errorcounter++;
            }
            if (State == '') {
                $('#edit_state').css('border-color', 'red');
                errorcounter++;
            }
            if (Zip == '') {
                $('#edit_zip').css('border-color', 'red');
                errorcounter++;
            }
            if (errorcounter > 0) {
                return false;
            }
            $.ajax({
                type: "POST",
                url: jobCapperBaseUrl + "ajaxdata/save_client_address",
                data: {
                    AddressID: AddressID,
                    AddressLine1: AddressLine1,
                    AddressLine2: AddressLine2,
                    City: City,
                    State: State,
                    Zip: Zip
                },
                success: function (resp) {
                    $("#client_address_display").html(resp);
                }
            });
            $('#myModal_edit_client_address').modal('hide');
        });
    });
    var sortSelectBoxOption = function (select, attr, order) {
        if (attr === 'text') {
            if (order === 'asc') {
                $(select).html($(select).children('option').sort(function (x, y) {
                    return $(x).text().toUpperCase() < $(y).text().toUpperCase() ? -1 : 1;
                }));
                $(select).get(0).selectedIndex = 0;

                //e.preventDefault();
            }

            //end asc
            if (order === 'desc') {
                $(select).html($(select).children('option').sort(function (y, x) {
                    return $(x).text().toUpperCase() < $(y).text().toUpperCase() ? -1 : 1;
                }));
                $(select).get(0).selectedIndex = 0;

                e.preventDefault();
            }

            //end desc
        }
    };

</script>