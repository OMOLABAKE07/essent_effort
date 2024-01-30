<template>
  <div class="main-card card">
    <form @submit.prevent="updateSession" v-if="has_permission('core.structure.calendar.update')">
      <div class="card-body">
          <div class="row">
            <div class="col-md-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Name</span>
                </div>
                <input type="text" class="form-control" v-model="current_sess.session_name" v-mask="'####/####'" required /><br>
              </div>
              <!-- <p class="text-danger ml-2">{{validationError('sess_name')}}</p>   -->
            </div>

            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Status</span>
                </div>
                    <select  class="form-control custom-select" v-model="current_sess.status" required>
                    <option value="">-- Choose --</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                  </select>
              </div> 
              <!-- <p>{{validationError('status')}}</p> -->
            </div>

          </div>                          

      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
      </div>
    </form>
    <div class="alert alert-danger" v-else>
      <p>You do not have right permission to perform this action</p>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VueMask from 'v-mask';
export default {
    name: "edit-session",
  props: {
    current_sess: {},
    my_modal: Object
  },
  components: {
    // VuePerfectScrollbar,
    // VueElementLoading
    VueMask
  },
  data: () => ({
    EditLoading : false,
  }),
  methods: {
    updateSession() {
    
        axios.put(this.route('core.structure.calendar.session.update', {session_id: this.current_sess.id}), this.current_sess)
          .then(res=>{
              toastr.success("Session Updated");
              this.$emit('session-updated', res.data);
              this.my_modal.hide("edit-session");  
          }).catch(err=>{

          })
    },

    closeMe() {
      this.my_modal.hide("edit-session");
    }
  },

  mounted: function() {

  }
};
</script>

<style>
</style>
