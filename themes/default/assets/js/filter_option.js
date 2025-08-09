
$(document).ready(function () {
  var $products = $('.grid-products'),
    $variants = $('.grid-variants'),
    $filters = $("#filters select"),
    product_filter = new ProductFilterLevel2($products, $variants, $filters);
  product_filter.init();

});

function ProductFilterLevel2(products, variants, filters) {
  var _this = this;

  this.init = function () {
    this.products = products;
    this.variants = variants;
    this.filters = filters;
    this.bindEvents();
  };


  this.filterGridProducts = function () {
    //hide all
    _this.products.hide();
    var filteredProducts = _this.variants;
    //filter by colour, size, shape etc
    var filterAttributes = $('.filter-attributes');
    // for each attribute check the corresponding attribute filters selected
    $('#selected_filters').html('');
    filterAttributes.each(function () {
      //alert('saff');
      //console.dir(this);
      var selectedFilters = $(this).find(':selected');
      // if selected filter by the attribute
      if (selectedFilters.length && selectedFilters.val() != '') {
        //console.dir(selectedFilters.val());
        var selectedFiltersValues = [];
        //console.dir(selectedFilters.parent().attr('name'));
        var fieldname = selectedFilters.parent().attr('name');

        selectedFilters.each(function () {
          var currentFilter = $(this);
          selectedFiltersValues.push("[data-" + currentFilter.attr('name') + "='" + currentFilter.val() + "']");
          var wrapper = $('<div class="' + currentFilter.attr('id') + '_wrapper">');
          var link = $('<a href="#" class="remove_filter" data-id="' + currentFilter.attr('id') + '">X11</a>');
          link.on('click', function () {
            //alert(wrapper);
            $(wrapper).remove();
            /*  $("#filters input[type='checkbox'][id='" + currentFilter.attr('id') + "']").prop('checked', false);
             $("#filters input[type='checkbox'][id='" + currentFilter.attr('id') + "']").attr('checked', false); */
            _this.filterGridProducts();
          });


          if (fieldname == 'ASpage_name') {
            $(wrapper).append('<select class="append_option"><option>' + currentFilter.text() + '</option></select> ');
          } else {
            $(wrapper).append(currentFilter.text() + ' ');
          }


          $(wrapper).append($(link));
          $('#selected_filters').append($(wrapper));

          //$('#selected_filters').append( '<div class="'+currentFilter.attr('id') + '_wrapper">'+currentFilter.val() + ' <a href="#" class="remove_filter" data-id="'+currentFilter.attr('id') + '">X</a> </div>');
        });
        filteredProducts = filteredProducts.filter(selectedFiltersValues.join(','));
      }
    });
    filteredProducts.parent().show();
  };
  this.bindEvents = function () {
    this.filters.click(this.filterGridProducts);
    $('#none').click(this.removeAllFilters);
  };


  this.removeAllFilters = function () {
    _this.filters.prop('checked', false);
    _this.products.show();
  }
}
