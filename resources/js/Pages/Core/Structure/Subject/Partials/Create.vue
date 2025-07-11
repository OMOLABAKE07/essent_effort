<template>
  <div class="main-card card">
    <form @submit.prevent="createSubject" v-if="has_permission('core.structure.subjects.create')">
      <VueElementLoading  :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row"> 
            <div class="col-md-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Subject Code</span>
                </div>
                <input type="text" class="form-control" v-model="form.subject_code" required />
                </div>
            </div> 
            <div class="col-md-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Subject Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.subject_name" required />
                </div>
            </div> 
             <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Division</span>
                </div>
                <select  class="form-control custom-select" v-model="form.division_id" >
                    <option value="">-- choose --</option>
                    <option v-for="(d,i) in division.data" :value="d.id" :key="i">{{d.name}}</option>
                </select>
              </div>
            </div> 
            <div class="d-block text-right card-footer col-md-12">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" > Create Subject</button>
            </div>
        </div>
      </div>
    </form>
    <div class="alert alert-danger" v-else>
      <p>You do not have permission for this</p>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

export default {

 props:['division', 'my_modal'],
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data(){
    return{
      loading : false,
      form:{},
    }
  },
  methods: {
    
    createSubject() {
      this.loading = true;
      let url = this.route("core.structure.subjects.add_subject");
        axios.post(url, this.form)
        .then(res => {
          if(res.status == 270) {
             this.$swal({
                icon: 'error',
                title: 'Error...',
                html: "<p>Subject code already exist</p>",
                showCloseButton: false,
                showCancelButton: false,
                focusConfirm: false,
               })
          } else {
            this.$emit("subject-created");
            this.closeMe();

          }
        }).catch(err => {
            toastr.error("Unable to add subject");
        }).finally(res => {
           this.loading = false;

        })
    },
    closeMe() {
      this.my_modal.hide("create-subject");
    },
  },
  mounted() {
  },
};
</script>

<style>
</style>
