<template>
  <transition name="fade" mode="out-in">
    <div class="row">
      <div class="col-sm-12">
        <div class="mb-3 card">
          <!-- <div class="card-header-tab card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                            Set School Quota for {{ school.school_name + '('+school.school_code+')' }}
                        </div>
                    </div> -->
          <div class="card-body">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />

            <div class="row">
              <div class="col-md-12">
                <div class="alert alert-info">
                  <h4>
                    To ensure smooth process, please follow these steps
                    carefully
                  </h4>
                  <ul>
                    <li>
                      <strong> Select Your Class:</strong>
                      From the provided dropdown list, please select your
                      desired class.
                    </li>
                    <li>
                      <strong>Set Quota: </strong>
                      After selecting your class, set a quota. The quota refers
                      to the maximum number of students that can enroll in the
                      class.
                    </li>
                    <li>
                      <strong>Delete Quota: </strong>
                      Should in case there was an error while running your set
                      up. use the delete button
                    </li>
                  </ul>
                  Thank you for your attention and cooperation!
                </div>
              </div>
              <div class="col-md-5">
                <div class="row">
                  <div class="col-md-12 my-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Classes</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="form.class_id"
                      >
                        <option value="">-- choose one --</option>
                        <option
                          v-for="(c, i) in classes"
                          :key="i"
                          :value="c.id"
                        >
                          {{ c.name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12 my-3">
                    <div class="input-group mb-3">
                      <div class="input-group-prepend">
                        <span class="input-group-text" id="basic-addon1"
                          >Set Quota</span
                        >
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="form.quota"
                      />
                    </div>
                  </div>
                  <div class="col-md-12">
                    <button
                      class="btn btn-primary btn-block"
                      @click="setQuota()"
                    >
                      Save
                    </button>
                  </div>
                </div>
              </div>
              <div class="col-md-7">
                <div class="row">
                  <div class="col-md-12">
                    <table
                      class="table table-sm table-striped table-bordered table-hover"
                    >
                      <thead>
                        <th>Class</th>
                        <th>Quota</th>
                        <th>Space</th>
                        <th width="20%">Action</th>
                      </thead>
                      <tbody>
                        <tr v-for="(q, i) in quotas">
                          <td>{{ q.classes.name }}</td>
                          <td>{{ q.quota }}</td>
                          <td>{{ q.quota }}</td>
                          <td>
                            <button
                              class="btn btn-outline-danger"
                              @click="delteQuota(q)"
                            >
                              <i class="fa fa-trash"></i>
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer table-responsive"></div>
        </div>
      </div>
    </div>
  </transition>
</template>
  
<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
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
import toastr from "toastr";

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
  components: {
    VueElementLoading,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
  },
  props: {
    school: Object,
    admission_id: Number | String,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      classes: {},
      quotas: {},
      form: {},
    };
  },
  methods: {
    getClasses() {
      axios
        .post(`/admission/get-admission-classes/${this.school.school_type_id}`)
        .then((res) => {
          this.classes = res.data;
        });
    },

    getQuota() {
      axios
        .post(`/admission/get-quota/${this.school.id}/${this.admission_id}`)
        .then((res) => {
          this.quotas = res.data;
        });
    },

    setQuota() {
      this.loading = true;
      this.loading_text = "Processing";
      axios
        .post(
          `/admission/set-quota/${this.school.id}/${this.admission_id}`,
          this.form
        )
        .then((res) => {
          this.getQuota();
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
          this.form = {};
        });
    },

    delteQuota(quota) {
      this.$swal({
        icon: "info",
        title: "Do you want to Delete this Quota",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          this.loading_text = "Processing";
          axios
            .delete(`/admission/delete-quota/${quota.id}`)
            .then((res) => {
              this.getQuota();
            })
            .finally(() => {
              this.form = {};
              this.loading = false;
              this.loading_text = "";
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },

  mounted() {
    this.getClasses();
    this.getQuota();
  },
  computed: {},
};
</script>
  
<style></style>
  