
<?php if(isset($_GET['id'])){

$city = $this->db->get_where('admin', array('id'=>base64_decode($_GET['id'])))->result();

foreach($city as $c){ ?>


<div class="row">
    <div class="col-md-6">
        
        <div class="main-card mb-12 card  ">

            <form method="post" action="<?= base_url().'superadmin/admins/update/'.$c->id; ?>" enctype="multipart/form-data">

                <div class="card-header">
                    <h5 class="card-title"><?= ucwords('manage admin'); ?></h5>
                </div>

                <div class="card-body">

                    <div class="col-md-12">

                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>Name</label>
                                <input type="text" name="name" value="<?=$c->name?>" class="form-control" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Email</label>
                                <input type="email" name="email" value="<?=$c->email?>" class="form-control" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Password</label>
                                <input type="text" name="password" value="<?=$c->pass_view?>" class="form-control" required>
                            </div>
                            
                            <div class="col-md-12 form-group">
                                <label>Choose Location</label>
                                <select name="location" class="form-control" required>
                                    <option value="">------Select-------</option>
                                    <?php
                                        foreach($cities as $ct){
                                    ?>
                                    <option value="<?=$ct->city_id;?>" <?=$ct->city_id == $c->location ? "selected" : "";?>><?=$ct->name;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <br/>
                        </div>
                    </div>

                <div class="card-footer">

                    <button class="btn btn-primary btn-block" type="submit">Update City</button>

                </div>


            </form>

        </div>

    </div>

</div>
</div>


<?php } } else{ ?>

<div class="row">
    <div class="col-md-6">
        
        <div class="main-card mb-12 card  ">

            <form method="post" action="<?= base_url().'superadmin/admins/add/'; ?>" enctype="multipart/form-data">

                <div class="card-header">
                    <h5 class="card-title"><?= ucwords('manage admin'); ?></h5>
                </div>

                <div class="card-body">

                    <div class="col-md-12">

                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Password</label>
                                <input type="text" name="password" class="form-control" required>
                            </div>
                            
                            <div class="col-md-12 form-group">
                                <label>Choose Location</label>
                                <select name="location" class="form-control" required>
                                    <option value="">------Select-------</option>
                                    <?php
                                        foreach($cities as $ct){
                                    ?>
                                    <option value="<?=$ct->city_id;?>"><?=$ct->name;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary btn-block" type="submit">Add Admin</button>
                </div>
            </form>
        </div>
    </div>


      <div class="col-lg-6">
     
           <div class="card">
                   
               <div class="card-body table-responsive">
                     
                    <table  id="example" class="table table-hover table-striped table-bordered">
                    
                        <thead>
                          <tr>
                          <th>Sr. No.</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Password</th>
                          <th>Action</th>
                          </tr>
                        </thead>
                    
                        <tbody>
                            <?php  $count = 1; 
                            foreach($admins as $data):   ?>
                            <tr>
                              <td><?php echo $count++; ?></td>
                              <td><?= $data['name']; ?></td>
                              <td><?= $data['email']; ?></td>
                              <td><?= $data['pass_view']; ?></td>
                              <td>
                                    <a href="<?= base_url(); ?>superadmin/admins?id=<?= base64_encode($data['id']); ?>" class="text-white btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <a href="<?= base_url(); ?>superadmin/admins/delete?id=<?= base64_encode($data['id']); ?>" onclick="return confirm('Are you sure you want to delete this ?');" class="text-white btn btn-sm btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                              </td>
                            </tr>
                        
                        <?php endforeach; ?>
                      
                        </tbody>

                  </table>
                
               </div>

           </div>
     
       
      </div>

</div>
<br/>

</div>


<?php } ?>