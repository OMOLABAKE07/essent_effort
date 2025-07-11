<template>
<div class="main-card card">
      <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
        />
     <form @submit.prevent="CreateGateway" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info shadow-sm" v-if="error_mssg">
            <h4>{{error_mssg}}</h4>
          </div>
        <div class="row">
          <div class="col-md-12">
              <div class="col-md-12 ">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Gateway Name</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.name" />
                  </div>
              </div>
              <div class="col-md-12 mt-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Public Key</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.public_key" />
                  </div>
              </div>
              <div class="col-md-12 mt-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Private Key</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.private_key" />
                  </div>
              </div>
              <div class="col-md-12 mt-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Merchant ID</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.merchant_id" />
                  </div>
              </div>
              <div class="col-md-12 mt-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Encryption Type</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.enc_type" />
                  </div>
              </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" >Save Gateway</button>
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import vSelect from 'vue-select'
import VueElementLoading from "vue-element-loading";

export default {
    components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    'v-select': vSelect,
  },
  props:['my_modal', 'data'],
  data() {
      return {
        form: {},
          selected:{},
          sch_n: '',
          loading:false,
          filters: {},
          schools: [],
          error_mssg:"",
          school_programmes:[],
          class_school:[],
          getClassesLoading: false,
      }
  },
  methods: {
    CreateGateway() {
        this.loading = true;
        let url = "";
        if(this.form.id){
          url = this.route("revenue_manager.setup.gateway.update", {payment_gateway_id:this.form.id});
        }else{
          url = this.route("revenue_manager.setup.gateway.create");
        }
        console.log(url)
        axios.post(url, this.form)
        .then(res => {
            this.loading = false;
            toastr.success("Gateway created Successfully");
            this.$emit("gateway-created");
            this.closeMe();

        }).catch(err => {
            this.loading = false;
            toastr.error("Unable to create Gateway");
        }).finally(() => {this.loading = false})
    },
    getDataImg(data){
        this.form.image = data;
    },
    closeMe() {
      this.my_modal.hide("create-gateway");
    },


  },
  mounted() {
      this.form = this.data
  },
}
</script>
