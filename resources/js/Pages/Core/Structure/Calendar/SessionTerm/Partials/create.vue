<template>
  <div class="main-card card">
    <VueElementLoading
      :active="ses_term_loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createSessionTerm" v-if="has_permission('core.structure.calendar.create')">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.session_id"
                required
              >
                <option value="">-- Select --</option>
                <option v-for="session in sessions" :key="session.id"
                  :value="session.id"
                >{{session.session_name}}</option>
              </select>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Term</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.term_id"
                required
              >
                <option value="">-- Select --</option>
                <option v-for="ter in terms" :value="ter.id" :key="ter.id">{{ter.term_name}}</option>
              </select>
              <has-error :form="form" field="term_id"></has-error>
            </div>
            
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.status"
                required
              >
                <option value="">-- Select --</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
              <has-error :form="form" field="status"></has-error>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Enable Result Upload</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.enable_result_upload"
                required
              >
                <option value="">-- Select --</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
              </select>
              <has-error :form="form" field="status"></has-error>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Create Session Term</button>
      </div>
    </form>
    <div class="alert alert-danger" v-else>
      <p>You do not have the right permission to perform action</p>
    </div>
  </div>
</template>
<script>

import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  props: {
    my_modal: Object,
    sessions: Array,
    terms: Array,
  },
  components: {
   
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  data() {
    return {
      ses_term_loading: false,
      form: {
        session_id: "",
        term_id: "",
        status: "",
        enable_result_upload: "",
      },
    };
  },
  methods: {
    createSessionTerm() {
      this.ses_term_loading = true;
      axios.post(this.route('core.structure.calendar.session.term.create'), this.form)
          .then(res=>{
              toastr.success("New Session Term Created ");
              this.$emit('session_term_created', res.data);
              this.my_modal.hide("create-session-term");
              this.ses_term_loading = false;
          }).catch(err=>{
            this.ses_term_loading = false;
          })
    },
    closeMe() {
      this.my_modal.hide("create-session-term");
    },
  },
  mounted: function () {
  },
};
</script>
<style scoped>
</style>