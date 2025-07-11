<template>
  <div class="main-card card">
    <form @submit.prevent="updateAdmission">
      <VueElementLoading  :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">

          <div class="row">

            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Admission Name</span>
                </div>
                <input type="text" class="form-control" v-model="current_sess.admission_name" >
              </div>
            </div>

            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session</span>
                </div>
                  <select class="form-control custom" v-model="current_sess.session_id">
                    <option value="">--select session--</option>
                    <option  v-for="s in sessions.data" :value="s.id" :key="s.id">{{s.session_name}}</option>
                  </select>
              </div>
            </div>

            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Application Type</span>
                </div>
                  <select class="form-control custom" v-model="current_sess.apptype_id">
                    <option value="">--select application types--</option>
                    <option :value="appType.id" v-for="(appType, index) in app_types" :key="index">{{appType.apptype_name}}</option>
                  </select>
              </div>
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

            </div>
            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Apply status</span>
                </div>
                <select  class="form-control custom-select" v-model="current_sess.apply_status" >
                  <option value="">-- choose --</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
            </div>

            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Amount</span>
                </div>
                <input type="text" class="form-control" v-model="current_sess.amount" >
              </div>
            </div>

            <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Cut Off Mark</span>
              </div>
              <input type="number" class="form-control" v-model="current_sess.cut_off" >
            </div>
          </div>

            <div class="col-md-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Exam Date & Time</span>
                </div>
                <input type="datetime-local" class="form-control" v-model="current_sess.exam_date_and_time" >
                </div>
            </div>

            <div class="col-md-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Resumption Date & Time</span>
                </div>
                <input type="datetime-local" class="form-control" v-model="current_sess.resumption_date_and_time" >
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
import toastr from "toastr";
import VueMask from 'v-mask';
// import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
    name: "edit-session",
  props: {
    current_sess: {},
    sessions : {},
    my_modal: Object
  },
  components: {
    // VuePerfectScrollbar,
    VueElementLoading,
    VueMask
  },
  data: () => ({
    loading : false,
  }),
  methods: {
    updateAdmission() {
      this.loading = true;
      let data = new FormData();
      data.append("admission_name", this.current_sess.admission_name);
      data.append("session_id", this.current_sess.session_id);
      data.append("apptype_id", this.current_sess.apptype_id);
      data.append("status", this.current_sess.status);
      data.append("apply_status", this.current_sess.apply_status);
      data.append("amount", this.current_sess.amount);
      data.append("cut_off", this.current_sess.cut_off);
      data.append("exam_date_and_time", this.current_sess.exam_date_and_time);
      data.append("id", this.current_sess.id);

        axios.post(route('admission.update'), data)
          .then(res=>{
              this.loading = false;
              toastr['success'](res.data.message)
              this.$inertia.visit('/admission/setup');
          }).catch(err=>{
            this.loading = false;
            toastr['error'](err.response.data.message)
          })

    },
     getAppTypes(){
        this.loading = true;
          axios.get(route('admission.getAppType'))
          .then(res=>{
            this.loading = false;
            this.app_types = res.data
          }).catch(err=>{
            this.loading = false;
            toastr['error'](err.response.data.message)
          })
      },

    closeMe() {
      this.my_modal.hide("edit-session");
    }
  },

  mounted: function() {
    this.getAppTypes();
  }
};
</script>

<style>
</style>
