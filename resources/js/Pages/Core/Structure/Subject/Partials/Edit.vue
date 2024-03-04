<template>
  <div class="main-card card">
    <form @submit.prevent="updateSubject" v-if="has_permission('core.structure.subjects.update')">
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
                    <option v-for="div in divisions.data" :value="div.id" :key="div.id">{{div.name}}</option>
                </select>
              </div>
            </div> 
            <div class="d-block text-right card-footer col-md-12">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" > Update Subject</button>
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
  props:{
    my_modal:Object,
    subjectData: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data(){
    return{
      loading : false,
      form: this.subjectData,
      divisions: {},
    }
  },
  methods: {
    
    updateSubject() {
      this.loading = true;
      let url = this.route("core.structure.subjects.update");
        axios.post(url, this.form)
        .then(res => {
        
            this.$emit("updated")
            this.closeMe();

        
        }).catch(err => {
            toastr.error("Unable to update subject");
        }).finally(res => {
           this.loading = false;

        })
    },
    closeMe() {
      this.my_modal.hide("edit-subject");
    },
    getDivision() {
      axios.get(this.route('api.divisions'))
      .then(res => {
        this.divisions = res.data
        
      }).catch(err => {

      })
    }
  },
  mounted(){
    this.getDivision();
  }
};
</script>

<style>
</style>
