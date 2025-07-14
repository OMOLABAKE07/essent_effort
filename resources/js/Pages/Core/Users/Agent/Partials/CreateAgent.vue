<template>
<div class="main-card card">
     <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
        />
     <form @submit.prevent="createAgent" enctype="multipart/form-data">
      <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <ImageUpload @imgData="getDataImg($event)" />
            </div>
          <div class="col-md-8">
            <div class="row">
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Surname</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.lname"  required/>
                    </div>
                </div>
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">First Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.fname"  required/>
                    </div>
                </div>
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Other Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.mname"  required/>
                    </div>
                </div>
                <div class="col-md-12 mt-3">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Email</span>
                                </div>
                                <input type="text" class="form-control" v-model="form.email"  required/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Phone</span>
                                </div>
                                <input type="text" class="form-control" v-model="form.phone"  />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 mt-3">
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
               
            </div>
          </div>
          <div class="col-md-12 my-2">
               <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Address</span>
                    </div>
                    <textarea name="" id="" cols="30" rows="5" class="form-control" v-model="form.address" required></textarea>
                </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm"   >Create</button>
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
  props:['my_modal'],
  data() {
        return {
          form: {},
          sts: false,
          loading:false,
          filters: {},
         }
  },
  methods: {
    createAgent() {
        this.loading = true;
        let url = this.route("core.users.agents.add_agent");
        let form_data = new FormData;
        form_data.append('lname', this.form.lname);
        form_data.append('fname', this.form.fname);
        form_data.append('mname', this.form.mname);
        form_data.append('sex', this.form.sex);
        form_data.append('phone', this.form.phone);
        form_data.append('address', this.form.address);
        form_data.append('email', this.form.email);
        form_data.append('image', this.form.image);

        axios.post(url, form_data)
        .then(res => {
            this.closeMe();
            toastr.success("Agent created Successfully");
            this.$emit("parent_created");

        }).catch(err => {
            toastr.error("Unable to create agent");
        }).finally(() => {this.loading = false})
    },
    getDataImg(data){
        
        this.form.image = data;
    },
    closeMe() {
      this.my_modal.hide("create-agent");
    },
    
  },
  mounted() {
       
  },
}
</script>