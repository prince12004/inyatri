
<link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/admin/texteditor/texteditor.css">

<script src="<?= base_url(); ?>assets/admin/texteditor/bootstrap.bundle.js"></script>

<script src="<?= base_url(); ?>assets/admin/plugins/jquery/jquery.min.js"></script>

<script src="<?= base_url(); ?>assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="<?= base_url(); ?>assets/admin/plugins/summernote/summernote-bs4.min.js"></script>


<script>
  $(function () {
    $('.textarea').summernote(
  {
  height: 400,
  focus: true
}
  );
  })
</script>

<div class="row">

<?php
    if(isset($_GET["edit_term"])){
        $tid = $_GET["edit_term"];
        $coup = $this->db->get_where("term", ["id"=>$tid])->row();
?>
  <div class="col-md-12">
		<div class="main-card mb-12 card  ">


			<div class="card">

				<div class="card-header">
                	
                	<h5 class="card-title"><?= ucwords('update Terms & Conditions '); ?></h5>

                </div>
           		
           		<form  method="post" action="<?= base_url().'admin/termcnd/update'; ?>" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $coup->id; ?>"/>
            <div class="card-body">
            
          
            
           <div class="form-group">
                <div class="col-md-12 mb-12">
                   <label><?= ucwords('title'); ?></label>
                   <input type="text" class="form-control" value="<?= $coup->title; ?>" required name="title"/>
                </div>
            </div>
             <div class="form-group">
                <div class="col-md-12 mb-12">
                   <label><?= ucwords('sequence'); ?></label>
                   <input type="text" class="form-control" required value="<?= $coup->sequence; ?>" name="sequence"/>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 mb-12">
                   <label><?= ucwords('Description'); ?></label>
                   <textarea class="form-control textarea" required name="description"><?= $coup->description; ?></textarea>
                </div>
            </div>
          
          
          </div>
			    

                <div class="card-footer">

		            <button class="btn btn-warning btn-block" type="submit">Update Terms & Conditions </button>

                </div>

             </form>
                


            </div>

        </div>

		</div>
   <?php        
    }
    else{
    ?>
	<div class="col-md-12">
		<div class="main-card mb-12 card  ">


			<div class="card">

				<div class="card-header">
                	
                	<h5 class="card-title"><?= ucwords('add Terms & Conditions '); ?></h5>

                </div>
           		
           		<form  method="post" action="<?= base_url().'admin/termcnd/insert'; ?>" enctype="multipart/form-data">

      <div class="card-body">
            
        
            <div class="form-group">
                <div class="col-md-12 mb-12">
                   <label><?= ucwords('title'); ?></label>
                   <input type="text" class="form-control" required name="title"/>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 mb-12">
                   <label><?= ucwords('Description'); ?></label>
                   <textarea class="form-control textarea" required name="description"></textarea>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 mb-12">
                   <label><?= ucwords('sequence'); ?></label>
                   <input type="text" class="form-control" required name="sequence"/>
                </div>
            </div>
              
           </div>
			    

                <div class="card-footer">

		            <button class="btn btn-primary btn-block" type="submit">Add Terms & Conditions </button>

                </div>

             </form>
                


            </div>

        </div>

		</div>
<?php
    }
        ?>



 <div class="col-md-12">

        <div class="main-card mb-12 card  ">
            <div class="card-header card-success">
                <h5 class="card-title"><?= ucwords('list of all Terms & Conditions '); ?></h5>
            </div>

            <div class="card-body">
                     
                <table  id="example" class="table table-hover table-striped table-bordered">
            		<thead>
                      <tr>
                            <td width="1%">#</td>
                            <td>Title</td>
                            <td>Sequence</td>
                            <td>Action</td>
                        </tr>      
                    </thead>
            		<tbody>
                      <?php $a = 1; foreach($term as $c): ?>
                        <tr>
                            <td><?= $a++; ?></td>
                           
                            <td><?= $c['title']; ?></td>
                               <td><?= $c['sequence']; ?></td>
                            
                            <td>
                            
                            <a href="<?=  base_url(); ?>admin/termcnd?edit_term=<?= $c['id'] ?>" class="btn btn-warning btn-sm">    <i class="fa fa-pencil"></i>
                            </a>
                            
                            <a href="<?=  base_url(); ?>admin/termcnd/delete/<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this?');"><i class="fa fa-trash"></i></a>
                            
                            </td>
                        </tr>
                    <?php endforeach; ?>      
                    </tbody>

            	</table>
            </div>
                

        </div>

    </div>

</div>




</div>
<script src="https://cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
<script>
  CKEDITOR.replace( 'terms' );
</script>


