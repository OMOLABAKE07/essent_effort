<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                BECE Results
              </div>
              <div class="btn-actions-pane-right actions-icon-btn">
                  <button class="btn btn-success" @click="downloadExcel">
                      <i class="pe-7s-cloud-download mr-2"> </i>
                      <span> Download List</span>
                    </button>
              </div>
                
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <!-- <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA Filter</span>
                    </div>
                     <select
                    class="form-control custom-select"
                    v-model="filter.lga"
                    @change="
                       getSchools(filter.lga);
                    "
                  >
                    <option value="">-- choose one --</option>
                    <option
                      v-for="(lg, index) in lgas"
                      :key="index"
                      :value="lg.id"
                    >
                      {{ lg.lganame }}
                    </option>
                  </select>
                  </div>
                </div>
                 <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Filter</span>
                    </div>
                     <select
                        class="form-control custom-select"
                        v-model="filter.sch"
                        @change="
                        getApplicants(filter.sch);
                        "
                    >
                        <option value="">-- choose one --</option>
                        <option
                        v-for="(sch, index) in schools"
                        :key="index"
                        :value="sch.id"
                        >
                        {{ sch.school_name }}
                        </option>
                  </select>
                  </div>
                </div> -->
              </div>
              <div class="scroll-area-lg">
                <table class="table table-sm table-striped table-bordered table-hover" v-if="applicants.length">
                  <thead>
                    <tr>
                        <th>#</th>
                        <th>Student No.</th>
                        <th>Full Name</th>
                        <th>AR</th>
                        <th>BS</th>
                        <th>BU</th>
                        <th>CC</th>
                        <th>CR</th>
                        <th>EN</th>
                        <th>FR</th>
                        <th>HI</th>
                        <th>IR</th>
                        <th>MA</th>
                        <th>NV</th>
                        <th>PV</th>
                        <th>YO</th>
                    </tr>
                  </thead>
                  <tbody>
                       <tr v-for="(applicant, index) in applicants" :key="index">
                        <td>{{ index +1 }}</td>
                        <td>{{ applicant.ReferenceNumber}}</td>
                        <td>{{ applicant.Fullname}}</td>
                        <td>{{ applicant.AR }}</td>
                        <td>{{ applicant.BS }}</td>
                        <td>{{ applicant.BU }}</td>
                        <td>{{ applicant.CC }}</td>
                        <td>{{ applicant.CR }}</td>
                        <td>{{ applicant.EN }}</td>
                        <td>{{ applicant.FR }}</td>
                        <td>{{ applicant.HI }}</td>
                        <td>{{ applicant.IR }}</td>
                        <td>{{ applicant.MA }}</td>
                        <td>{{ applicant.NV }}</td>
                        <td>{{ applicant.PV }}</td>
                        <td>{{ applicant.YO }}</td>
                    </tr>
                  </tbody>
                </table>
                <div class="alert alert-info text-center" v-else>
                    <h3>No BECE result uploaded for your school yet</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal id="create-card" size="lg" hide-footer title="Create Admission">
      <create :my_modal="this.$bvModal" :sessions="sessions" />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-session" size="lg" hide-footer title="Edit Session">
      <edit :my_modal="this.$bvModal" :sessions="sessions" :current_sess="current_session"  />
    </b-modal>
     <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Applicant School."
    >
      <!-- <ChangeSchool :my_modal="this.$bvModal"  :applicant_id ="current_applicant_id" :id="current_id" @schoolChanged = "schoolChanged" /> -->
    </b-modal>
    <!-- END create Application modal -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import VueElementLoading from "vue-element-loading";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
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
  components: {
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data () {
   return {
       heading: "BECE Results",
        subheading: ".",
        icon: "pe-7s-map icon-gradient bg-tempting-azure",
        loading : false,
        applicants: [],
        sessions : {},
        current_sess : {}
    } 
  },
  methods : {
    // method to get all sessions
    getApplicants() {
      this.loading = true;
      let uri = "/admission/admin/bece/results/applicants";
      axios
        .get(uri)
        .then((res) => {
          this.applicants = res.data;
        })
        .catch((err) => {
          // console.log(err)
        })
        .finally(() => {
          this.loading = false;
        });
    },
    downloadExcel(){
        this.loading = true;
        axios({
                url: route('bece.results.applicants.download'),
                method: 'post',
                data: {
                    applicantData: this.applicants,
                    activeSession: this.$page.props.active_session.session.session_name,
                },
                responseType: 'blob',
            }).then((response) => {
                var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                var fileLink = document.createElement('a');

                fileLink.href = fileURL;
                fileLink.setAttribute('download', this.$page.props.active_session.session_name + '_' + this.applicants[0].School + '_BECE_Result_download.xlsx');
                document.body.appendChild(fileLink);

                fileLink.click();
            })
            .finally(() => this.loading = false);
    },
    
  },
  
  mounted() {
    this.sessions = this.$page.props.active_session.session;
      this.getApplicants();
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style>
</style>
