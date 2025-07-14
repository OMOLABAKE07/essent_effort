<template>
  <div class="main-card card">
    <form @submit.prevent="createSession" v-if="has_permission('core.structure.calendar.create')">
      <div class="card-body">
        <div class="row"> 

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session Name</span>
              </div>
              <input type="text" class="form-control" v-model="session_details.session_name" v-mask="'####/####'" required/>
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                  <select  class="form-control custom-select" v-model="session_details.status" required>
                  <option value="">-- choose --</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
            </div>
          </div> 
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Create Session</button>
      </div>
    </form>
    <div class="alert alert-danger" v-else>
      <p>You do not have right permission to perform this action</p>
    </div>
  </div>
</template>

<script>
// import toastr from "toastr";
// import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueMask from 'v-mask';
import toastr from "toastr";
export default {
  props: {
    my_modal: Object
  },
  components: {
    VueMask
  },
  data: () => ({
    session_details: {
      name: "",
      status:""
    },
    errors:null,
  }),
  
  methods: {
      createSession(){
          axios.post(this.route('core.structure.calendar.session.create'), this.session_details)
          .then(res=>{
              toastr.success("New Session Created ");
              this.$emit('session-created', res.data);
              this.my_modal.hide("create-session");
          }).catch(err=>{
          })
      },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-session");
    },    
  },

  mounted () {      
  }
};
</script>

<style>
</style>
