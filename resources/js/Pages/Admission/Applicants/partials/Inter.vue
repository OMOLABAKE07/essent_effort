<template>
    <div>
        <form @submit.prevent="submitApplication" >
             <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
            <section>
                <h5>B. CANDIDATE’S PERSONAL INFORMATION</h5>
                <div class="card">
                <div class="card-header">
                    <div
                    class="card-header-title font-size-lg text-capitalize font-weight-normal"
                    >
                    <i
                        class="header-icon lnr-dice mr-3 text-muted opacity-6"
                    >
                    </i>
                    Personal Information
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                    <div class="col-sm-12">
                        <div class="row">
                           <div class="col-sm-3">
                                <h5>Passport</h5>
                                <div class="mb-3">
                                    <img
                                        v-if="form.image"
                                        :src="form.image"
                                        style="max-width: 100%; max-height: 170px"
                                    />
                                </div>

                                <UploadPassport
                                    :formTitle="formTitle"
                                    :imgType="imgType"
                                    v-on:imgData="getImgData($event)"
                                />
                            </div>
                            <div class="col-sm-9 mt-3">
                                <div class="row">
                                       <div class="col-sm-6 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Surname</span>
                                        </div>
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="form.lname"
                                            required
                                        />
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                    >First Name</span
                                    >
                                </div>
                                <input
                                    type="text"
                                    class="form-control"
                                    v-model="form.fname"
                                    required
                                />
                                </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                        >Middle Name</span
                                        >
                                    </div>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model="form.mname"
                                        required
                                    />
                                    </div>
                                </div>
                                <!-- <div class="col-sm-6 mb-3">
                                ARE YOU PHYSICALLY CHALLENGED?
                                <toggle-button
                                v-model="form.physical_challeng"
                                :labels="{
                                    checked: 'Yes',
                                    unchecked: 'No',
                                }"
                                :color="{
                                    checked: '#008000',
                                    unchecked: '#FF0000',
                                }"
                                :width="80"
                                @change="updateSettings($event)"
                                />
                                <div v-if="form.physical_challeng == true">
                                <b-form-group v-slot="{ ariaDescribedby }">
                                    <b-form-checkbox-group
                                    id="checkbox-group-class"
                                    v-model="selectedChallenges"
                                    :aria-describedby="ariaDescribedby"
                                    name="checkbox-group-program"
                                    >
                                    <b-form-checkbox
                                        :value="p.value"
                                        v-for="(p, index) in physicalChallenges"
                                        :key="index"
                                    >
                                        {{ p.name }}
                                    </b-form-checkbox>
                                    </b-form-checkbox-group>
                                </b-form-group>
                                </div>
                            </div> -->
                                <div class="col-md-6 mb-3">
                                    <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select
                                        class="form-control custom-select"
                                        v-model="form.gender"
                                        required
                                    >
                                        <option value="">-- choose --</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                        >Date of Birth</span
                                        >
                                    </div>
                                    <input
                                        type="date"
                                        class="form-control"
                                        v-model="form.dob"
                                        required
                                    />
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                        >State of Origin</span
                                        >
                                    </div>
                                    <select
                                        v-if="form.lgas == null"
                                        class="form-control custom-select"
                                        v-model="stOrigin"
                                        required
                                        @change="fetchLgaOrigin(stOrigin)"
                                    >
                                        <option value="">-- choose --</option>
                                        <option
                                        v-for="state in states"
                                        :key="state.id"
                                        :value="state.id"
                                        >
                                        {{ state.stname }}
                                        </option>
                                    </select>
                                    <select
                                        v-if="form.lgas != null"
                                        class="form-control custom-select"
                                        v-model="form.lgas.state_id"
                                        required
                                        @change="fetchLgaOrigin(form.lgas.state_id)"
                                    >
                                        <option value="">-- choose --</option>
                                        <option
                                        v-for="state in states"
                                        :key="state.id"
                                        :value="state.id"
                                        >
                                        {{ state.stname }}
                                        </option>
                                    </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                        class="input-group-text"
                                        v-if="lgaLoading == true"
                                        >
                                        <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                        </span>
                                        <span class="input-group-text" v-else
                                        >L.G.A Of Origin</span
                                        >
                                    </div>
                                    <select
                                        class="form-control custom-select"
                                        v-model="form.lga_id"
                                        required
                                    >
                                        <option value="">-- choose --</option>
                                        <option
                                        v-for="lga in lgaOrigin"
                                        :key="lga.id"
                                        :value="lga.id"
                                        >
                                        {{ lga.lganame }}
                                        </option>
                                    </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                        >Residential Address</span
                                        >
                                    </div>
                                    <textarea
                                        type="text"
                                        class="form-control"
                                        v-model="form.address"
                                        required
                                    ></textarea>
                                    </div>
                                </div>
                                </div>
                             
                            </div>
                            
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                        <i
                            class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Choose Previous School
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                        Choose previous school .<br />
                        </div>
                        <div class="row">
                            <div class="col-sm-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">L.G.A</span>
                                    </div>
                                    <select
                                    v-if="form.school_choice1 == null"
                                    class="form-control custom-select"
                                    v-model="form.prev_lga_id"
                                    @change="getSchoolChoice(form.prev_lga_id)"
                                    required
                                    >
                                    <option value="">-- choose --</option>
                                    <option
                                        v-for="lga in ogunLgas"
                                        :key="lga.id"
                                        :value="lga.id"
                                    >
                                        {{ lga.lganame }}
                                    </option>
                                    </select>
                                    <select
                                    v-if="form.school_choice1 != null"
                                    class="form-control custom-select"
                                    v-model="form.prev_lga_id"
                                    @change="
                                        getSchoolChoice(
                                        form.prev_lga_id
                                        )
                                    "
                                    >
                                    <option value="">-- choose --</option>
                                    <option
                                        v-for="lga in ogunLgas"
                                        :key="lga.id"
                                        :value="lga.id"
                                    >
                                        {{ lga.lganame }}
                                    </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-8 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span
                                        class="input-group-text"
                                        v-if="getSchoolTwoLoading == true"
                                    >
                                        <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                    </span>
                                    <span class="input-group-text" v-else
                                        >School</span
                                    >
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="form.prev_sch_id"
                                    required
                                    >
                                    <option value="">-- choose --</option>
                                    <option
                                        v-for="sch in schools"
                                        :key="sch.id"
                                        :value="sch.id"
                                    >
                                        {{ sch.school_name }}
                                    </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                  <div class="card">
                    <div class="card-header">
                        <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                        <i
                            class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Proposed School
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                        Please choose the choice of school you want to enrol your
                        ward to.<br />
                        </div>
                        <div class="row">
                            <div class="col-sm-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">L.G.A</span>
                                    </div>
                                    <select
                                    v-if="form.school_choice == null"
                                    class="form-control custom-select"
                                    v-model="form.proposed_lga_id"
                                    @change="getSchoolChoice2(form.proposed_lga_id)"
                                    required
                                    >
                                    <option value="">-- choose --</option>
                                    <option
                                        v-for="lga in ogunLgas"
                                        :key="lga.id"
                                        :value="lga.id"
                                    >
                                        {{ lga.lganame }}
                                    </option>
                                    </select>
                                    <select
                                    v-if="form.school_choice != null"
                                    class="form-control custom-select"
                                    v-model="form.proposed_lga_id"
                                    @change="
                                        getSchoolChoice2(
                                        form.proposed_lga_id
                                        )
                                    "
                                    >
                                    <option value="">-- choose --</option>
                                    <option
                                        v-for="lga in ogunLgas"
                                        :key="lga.id"
                                        :value="lga.id"
                                    >
                                        {{ lga.lganame }}
                                    </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-8 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span
                                        class="input-group-text"
                                        v-if="getSchoolTwoLoading2 == true"
                                    >
                                        <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                    </span>
                                    <span class="input-group-text" v-else
                                        >School</span
                                    >
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="form.sch_choice_id"
                                    required
                                    >
                                    <option value="">-- choose --</option>
                                    <option
                                        v-for="sch in schools2"
                                        :key="sch.id"
                                        :value="sch.id"
                                    >
                                        {{ sch.school_name }}
                                    </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-body">
                <div class="row">
                    <div class="col-sm-4">
                    <button class="btn btn-block btn-gray" type="reset">
                        Cancel
                    </button>
                    </div>
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                    <button class="btn btn-block btn-primary" type="submit">
                        Submit my Form
                    </button>
                    </div>
                </div>
                </div>
            </section>
        </form>
    </div>
</template>
<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import { ToggleButton } from "vue-js-toggle-button";
import UploadPassport from "./UploadPassport";

export default {
    components:{VueElementLoading,ToggleButton,UploadPassport},
    props:['application_id'],
    data: () => ({
    form:{},
    physicalChallenges: [
      { name: "Deaf", value: "deaf" },
      { name: "Dumb", value: "dumb" },
      { name: "Blind", value: "blind" },
      { name: "Lame", value: "lame" },
      { name: "Others", value: "others" },
    ],
    loading: false,
    formTitle: "Passport",
    imgType: "image/x-png,image/gif,image/jpeg",
    fileName: "Select image",
    getSchoolTwoLoading: false,
    getSchoolTwoLoading2: false,
    heading: "Screening Test Application",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    stOrigin: "",
    applicant: {},
    states: {},
    lgaLoading: false,
    lgaOrigin: {},
    schoolLga: "",
    schoolLga1: "",
    ogunLgas: {},
    filetype: "",
    schools: [],
    schools2: [],
    data:{},
    selectedChallenges: [],
  }),
methods: {
    getImgData(data) {
      this.form.image = data;
    },
    updateSettings(event) {
      this.form.physical_challeng = event.value;
    },
    getApplicantDetails() {
      this.loading = true;
      axios
        .post(route("admission.form.applicant_details"), { id: this.application_id,is_transfer:true })
        .then((res) => {
          this.heading = res.data.apptype_name.toUpperCase()
          this.form = res.data;
          this.selectedChallenges = [];
          this.form.physical_challeng_details.forEach((element) => {
            this.selectedChallenges.push(element);
          });
          if (this.form.lga_id != null) {
            this.fetchLgaOrigin(this.form.lgas.state_id);
          }

          if (this.form.school_choice != null) {
            this.getSchoolChoice(this.form.school_choice.state_lga_id);
          }
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    fetchStates() {
      axios
        .get(route("api.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {});
    },
    fetchLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + state_id)
        .then((res) => {
          this.lgaOrigin = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },
    getSchoolChoice(schoolLga) {
      this.getSchoolTwoLoading = true;
      axios
        .get(this.route("core.structure.school.get", {filters:{lga: schoolLga}}))
        .then((res) => {
          this.schools= res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolTwoLoading = false;
        });
    },
    getSchoolChoice2(schoolLga) {
      this.getSchoolTwoLoading2 = true;
      axios
        .get(this.route("core.structure.school.get", {filters:{lga: schoolLga}}))
        .then((res) => {
          this.schools2= res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolTwoLoading2 = false;
        });
    },
    submitApplication() {
      this.$swal({
        icon: "warning",
        title: "Submit Application",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          this.data.fname = this.form.fname;
          this.data.prev_sch = this.form.prev_sch_id;
          this.data.proposed_sch = this.form.sch_choice_id;
          this.data.mname = this.form.mname;
          this.data.lname = this.form.lname;
          this.data.gender = this.form.gender;
          this.data.dob = this.form.dob;
          this.data.lga_id = this.form.lga_id;
          this.data.address = this.form.address;
          this.data.admission_id = this.form.admission_id;
          this.data.image = this.form.image;
          this.data.id = this.form.application_id;
          axios
            .post(route("admission.form.inter"), this.data)
            .then((res) => {
              if (res.status == 200) {
                toastr["success"]('Form Submit Successfully You will be redirct to the print form page', "Success");
                this.$inertia.visit("/admission/printTransferForm", {
                  method: "get",
                  data: { id: res.data },
                  replace: false,
                  preserveState: false,
                  preserveScroll: false,
                  only: [],
                });
              }
              //this.getApplicantDetails();
            })
            .catch((err) => {
              if(err.response.status == 500) this.$swal("Error", "Unable to upload passport", "error");
              else this.$swal("Error", "Unable to submit form", "error");
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
  },
  mounted(){
    this.fetchStates();
    this.getApplicantDetails();
    this.fetchOgunLga();
    this.getSchoolChoice(this.form.prev_lga_id);
    this.getSchoolChoice2(this.form.proposed_lga_id);
   
  }
    
}
</script>