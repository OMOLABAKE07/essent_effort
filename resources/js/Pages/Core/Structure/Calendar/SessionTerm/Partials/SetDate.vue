<template>
  <div class="main-card card">
    <VueElementLoading
      :active="ses_term_loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="setClosingDate" v-if="has_permission('core.structure.calendar.create')">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Closing Date</span>
              </div>
              <input type="date" name="" v-model="form.closing_date" id="" class="form-control" required>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Resumption Date</span>
              </div>
              <input type="date" name="" v-model="form.resumption_date" id="" class="form-control" required>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Set Closing Date</button>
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
    current: Object,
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
      },
    };
  },
  methods: {
    setClosingDate() {
      this.ses_term_loading = true;
      axios.post(this.route('core.structure.calendar.session.term.setCloseDate', {session_term_id : this.current.id}), this.form)
          .then(res=>{
              toastr.success("Operation Successful");
               this.$emit('closeDateSet');
              this.my_modal.hide("set-close-date");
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