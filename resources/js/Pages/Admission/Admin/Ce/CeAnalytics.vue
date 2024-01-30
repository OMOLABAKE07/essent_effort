<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="row">
        <div class="col-md-4 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Sessions</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="session_id"
              @change="fetchAnalytics()"
            >
              <option value="">--Choose LGA--</option>
              <option v-for="se in sessions" :value="se.id" :key="se.id">
                {{ se.session_name }}
              </option>
            </select>
          </div>
        </div>
        <!-- <div class="col-md-4 mb-2">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">School LGA</span>
                        </div>
                        <select
                            class="form-control custom-select"
                            v-model="filters.lga"
                            @change="fetchAnalytics(); "
                        >
                            <option value="">--Choose LGA--</option>
                            <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                        </select>
                        </div>
                </div> -->
      </div>
      <div class="table-responsive-sm" v-if="schools.length > 0">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <table
          class="
            align-middle
            my-3
            table table-bordered table-striped table-hover
            m-2
          "
        >
          <thead>
            <tr>
              <th style="width:2%">#</th>
              <th style="width: 27%;">School Information</th>
              <th style="width:5%">Choice One</th>
              <th style="width:5%">Choice Two</th>
              <th style="width:5%">Choice Three</th>
              <th style="width:1%">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(dt, index) in schools" :key="index">
              <td class="text-muted">{{ index + 1 }}</td>
              <td>
                <div class="widget-content p-0">
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left mr-3">
                      <img
                        width="42"
                        height="50"
                        :src="dt.school_logo"
                        alt=""
                        class="rounded"
                      />
                    </div>
                    <div class="widget-content-left">
                      <div class="widget-heading">
                        {{ dt.school_name }}
                      </div>
                      <div class="widget-subheading">
                        {{ dt.type }} ({{ dt.school_category }})
                      </div>
                      <div class="widget-subheading">
                        Lga ({{ dt.lga.lganame }})
                      </div>
                    </div>
                    <div class="widget-content-right">
                      <div class="badge badge-danger" v-if="dt.school_code">
                        {{ dt.school_code }}
                      </div>
                      <br />

                      <!-- <div
                                v-if="
                                  dt.school_category == 'private' &&
                                  dt.school_type_id == 1
                                "
                                class="mt-2 badge"
                                :class="{
                                  'badge-warning':
                                    dt.school_approval_status == 'Under Review',
                                  'badge-success':
                                    dt.school_approval_status == 'Approved',
                                  'badge-danger':
                                    dt.school_approval_status == 'Unapproved',
                                }"
                              >
                                {{
                                    dt.school_approval_status == "Approved"
                                    ? "Approved":
                                    dt.school_approval_status == "Unapproved"
                                    ? "Unapproved":
                                    dt.school_approval_status == "Under Review"
                                    ? "Under Review":''
                                }}
                              </div> -->
                    </div>
                  </div>
                </div>
              </td>

              <td>
                <p class="fontss mb-0 text-center">{{ dt.sch_choice_one.toLocaleString() }}</p>
              </td>
              <td>
                <p class="fontss mb-0 text-center">{{ dt.sch_choice_two.toLocaleString() }}</p>
              </td>
              <td>
                <p class="fontss mb-0 text-center">{{ dt.sch_choice_three.toLocaleString() }}</p>
              </td>
              <td>
                <div class="btn-actions-pane-right actions-icon-btn">
                  <b-dropdown
                    toggle-class="btn-icon btn-icon-only"
                    variant="link"
                    right
                  >
                    <span slot="button-content">
                      <font-awesome-icon icon="th" />
                    </span>
                      <div>
                        <button
                          type="button"
                          tabindex="1"
                          class="dropdown-item"
                          @click="
                            downloadApplicant(dt);
                          "
                        >
                          <i class="dropdown-icon lnr-inbox"> </i
                          ><span>Download applicants</span>
                        </button>
                    </div>
                  </b-dropdown>
                      
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="alert alert-danger" v-else>
        <h4>No record found</h4>
      </div>
    </div>
    <div class="card-footer table-responsive"></div>
  </div>
</template>

<script>
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";

import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

export default {
  components: {
    VueElementLoading,
    Pagination,
     "font-awesome-icon": FontAwesomeIcon,
  },
  props: ["session_id", "lgas", "sessions"],
  data() {
    return {
      schools: { data: [] },
      loading: false,
      filters: { lga: "" },
    };
  },
  methods: {
    fetchAnalytics(url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("admission.admin.ce.get_school_applicant_analytics");
      axios
        .post(uri, { session_id: this.session_id, filters: this.filters })
        .then((res) => {
          this.schools = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    downloadApplicant(data){
      let payload={
        school_id: data.id,
        school_name: data.school_name,
        session: this.session_id,
      }
      this.$swal({
        icon: "info",
        title: "Download all applicant details for " + data.school_name,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading=true;
          axios({
            url:this.route("admission.admin.ce.download_school_applicant_analytics"), 
            method: 'post',
            data:{
              payload
            },
            responseType: 'blob'
          })
          .then((res) => {
            this.loading=false;
            var fileURL = window.URL.createObjectURL(new Blob([res.data]));
            var fileLink = document.createElement('a');

            fileLink.href = fileURL;
            fileLink.setAttribute('download', 'school_applicant_details.xlsx');
            document.body.appendChild(fileLink);

            fileLink.click();
            
          })
          .catch((err) => {
            this.loading=false;
            return toastr.error("Something went wrong")

          })
          .finally(() => {
            this.loading = false;
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    }
  },
  mounted() {
    this.fetchAnalytics();
  },
};
</script>

<style>
</style>
