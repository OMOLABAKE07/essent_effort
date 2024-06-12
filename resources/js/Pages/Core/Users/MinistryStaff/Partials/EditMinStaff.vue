<template>
<div class="main-card card">
    <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
     <form @submit.prevent="updateTeacher" enctype="multipart/form-data">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="row">
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Staff Id</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.userid"  required/>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Surname</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.lname"  required/>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">First Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.fname"  required/>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Other Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.mname"  required/>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Email</span>
                        </div>
                        <input type="email" class="form-control" v-model="form.email"  required/>
                    </div>
                </div>
                 <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Phone Number</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.phone"  required/>
                    </div>
                </div>
             
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Gender</span>
                        </div>
                        <select name="" class="form-control custom-select" required="" v-model="form.sex">
                          <option value="">--Select Gender--</option>
                          <option value="male">Male</option>
                          <option value="female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 my-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Ministry Type</span>
                            </div>
                            <select name="" class="form-control custom-select" required="" v-model="form.staff_type">
                            <option value="">--Select Type--</option>
                            <option value="zonal">Zonal</option>
                            <option value="administrative">Administrative</option>
                            </select>
                        </div>
                </div>
                 <div class="col-md-6 my-2" v-if="form.staff_type">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">User School Category</span>
                        </div>
                        <select name="" class="form-control custom-select" v-model="form.ministry_staff_category" required>
                            <option value="">--Select--</option>
                            <option value="subeb">SUBEB</option>
                            <option value="tescom">TESCOM</option>
                            <option value="all">ALL</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 mt-3 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Staff Status</span>
                  </div>
                  <select name="" class="form-control custom-select" v-model="form.status" required>
                      <option value="">--Select--</option>
                      <option value="active">Active</option>
                      <option value="retired">Retired</option>
                      <option value="inactive">Inactive</option>
                      <option value="suspended">Suspended</option>
                      <option value="dead">Dead</option>
                      <option value="transferred">Transferred</option>
                  </select>
              </div>
          </div>
                <div class="col-md-6 my-2" v-if="form.staff_type == 'zonal'">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Zonal lga</span>
                        </div>
                        <select name="" class="form-control custom-select" required="" v-model="form.zonal_lga_id">
                        <option value="">--Select zonal Type--</option>
                        <option v-for="(lga, index) in all_states_lga" :key="index" :value="lga.id">{{lga.lganame}}</option>
                        </select>
                    </div>
                </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import VueElementLoading from "vue-element-loading";

export default {
    components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
  },
  props:['my_modal', 'cur_min_st'],
  data() {
      return {
        form:this.cur_min_st,
          selected:{},
          all_states_lga:{},
          loading:false,
      }
  },
  methods: {
    fetchMoestLgas() {
        axios.get(this.route('api.get_moest_lga'))
        .then(res => {
            this.all_states_lga = res.data;
        })
     },
    updateTeacher() {
        this.loading = true;
        let form_data = new FormData;
        form_data.append('user_id', this.form.user_id);
        form_data.append('staff_id', this.form.userid);
        form_data.append('lname', this.form.lname);
        form_data.append('fname', this.form.fname);
        form_data.append('mname', this.form.mname);
        form_data.append('email', this.form.email);
        form_data.append('phone', this.form.phone);
        form_data.append('sex', this.form.sex);
        form_data.append('staff_type', this.form.staff_type);
        form_data.append('staff_status', this.form.status);
        form_data.append('ministry_staff_category', this.form.ministry_staff_category);
        form_data.append('zonal_lga_id', this.form.zonal_lga_id);
        
        axios.post(this.route("core.users.ministry_staff.update_min_staff"), form_data)
        .then(res => {
            this.closeMe();
            this.$emit('updated');
            toastr.success("Teacher updated Successfully");

        }).catch(err => {
            toastr.error("Unable to update teacher");
        }).finally(() => {this.loading = false})
    },
   
    closeMe() {
      this.my_modal.hide("edit-mins-staff");
    },
    
  },
  mounted() {
    this.fetchMoestLgas();
  },
}
</script>