<template>
  <div class="main-card card">
    <form @submit.prevent="create" >
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body px-5">
        <!-- <div class="alert alert-danger" v-if="errorMsg != ''">
          <li v-if="errorMsg.hasOwnProperty('school_abbreviation')">{{errorMsg.school_abbreviation[0]}}</li>
          <h6>{{ errorMsg }}</h6>
        </div> -->
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-append">
                <div class="input-group-text">
                  PUBLIC KEY
                </div>
              </div>
              <input v-model="current.public_key" disabled type="text" class="form-control" name="" id="">
               <div class="input-group-prepend">
                <button 
                  type="button" 
                  class="btn btn-info"
                  v-clipboard:copy="current.public_key"
                  v-clipboard:success="onCopy"
                  v-clipboard:error="onError"
                  >Copy</button>
              </div>
            </div>

          </div>
          <div class="col-md-12 mb-2">
            <div class="input-group">
              <div class="input-group-append">
                <div class="input-group-text">
                  PRIVATE KEY
                </div>
              </div>
              <input v-model="current.private_key" disabled type="text" class="form-control" name="" id="">
               <div class="input-group-prepend">
                <button 
                  type="button" 
                  class="btn btn-info"
                  v-clipboard:copy="current.private_key"
                  v-clipboard:success="onCopy"
                  v-clipboard:error="onError"
                >Copy</button>
              </div>
            </div>

          </div>
           <div class="col-md-12 mb-2">
            <div class="input-group">
              <div class="input-group-append">
                <div class="input-group-text">
                  SCHOOL CODE
                </div>
              </div>
              <input v-model="current.school_code" disabled type="text" class="form-control" name="" id="">
               <div class="input-group-prepend">
                <button class="btn btn-info">Copy</button>
              </div>
            </div>

          </div>
          <div class="col-md-12 mt-3">
            <div class="container text-center">
              <button type="button" class="btn btn-success btn-lg" @click="sendEmail">EMAIL CREDENTIALS TO SCHOOL SPA</button>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer col-md-12">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe"
        >
          Cancel
        </button>
      </div>
    </form>

      <!-- <b-modal
        id="school-admin"
        hide-footer
        title="Manage School Admin"
        size="lg"
      >
        <SchoolAdminUser
          :my_modal="my_modal"
          :school="data"
          @school-admin-detached="handle"
        />
      </b-modal> -->
  </div>

</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import SchoolAdminUser from '../Admin/Index'

export default {
  props: ['my_modal', 'current'],
  components: {
    VuePerfectScrollbar,
    VueElementLoading,SchoolAdminUser,
  },
  data() {
    return {
      loading: false,
      form: {},
      duplicateEntry:'',
      specialCharacterError: false,
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("view-keys");
    },
    doCopy(copy){
      this.$copyText({copy}).then(()=>{
        toastr.success("Key copied successfully");
      }, e =>{
        toastr.error("Unable to copy ");
      })
    },
    onCopy: function (e) {
      toastr.success('Key coppied successfully')
    },
    onError: function (e) {
      toastr.success('Key coppied successfully')

    },
    sendEmail() {
      this.loading=true;
      let payload  ={
        receiver:this.current.email,
        data:{private_key:this.current.private_key, public_key: this.current.public_key, school_code:this.current.school_code}
      }

      axios.post(this.route("core.structure.school.sendkeysToAdmin"), payload)
      .then(res => {
        this.loading=false;
        this.closeMe()
        toastr.success("Credentails sent successfully")
      }).catch(er => {
        this.loading=false;
        this.closeMe()
        toastr.error("Unable to send credentials")

      })
    }
  },
  mounted() {

  },
};
</script>

<style>
</style>
