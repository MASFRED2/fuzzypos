<script type="text/javascript">
	$(function() {
		// tabs
		$('#mytab a:first').tab('show');
		my_ajax('<?= base_url("masterdata/sediaan") ?>','#tab1');
		$(".link_tab").live('click',function() {
			var tab_id = $(this).attr('id');
			switch(tab_id){
				case 'sediaan_tab':
					if($('#tab1').html()== ''){
						my_ajax('<?= base_url("masterdata/sediaan") ?>','#tab1');
					}
				break;

				case 'satuan_tab':
					if($('#tab2').html()== ''){
						my_ajax('<?= base_url("masterdata/satuan") ?>','#tab2');
					}
				break;

			}
			return false;
		});
	});

	function paging(page, tab){
		switch(tab){
			case 1:
				get_list_sediaan(page);
			break;

			case 2:
				get_list_satuan(page);
			break;

			default:

			break;
		}
	}
</script>


<ul id="mytab" class="nav nav-tabs">
  <li class="link_tab" id="sediaan_tab"><a href="#tab1" data-toggle="tab"> Sediaan</a></li>
  <li class="link_tab" id="satuan_tab"><a href="#tab2" data-toggle="tab"> Satuan</a></li>  
  
</ul>
                  
<div class="tab-content">
  <div class="tab-pane" id="tab1"></div>
  <div class="tab-pane" id="tab2"></div>
</div>

             