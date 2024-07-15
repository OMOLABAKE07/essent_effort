<template>
  <div class="row">
    <div class="col-md-12" v-if="admission.status == 'active'">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
              <table class="table table-sm table-bordered table-hover">
                <tbody>
                  <tr>
                    <th>School Name/Code</th>
                    <td>
                      {{ admission.school_name }} {{ admission.school_code }}
                    </td>
                  </tr>
                  <tr>
                    <th>Cut-Off Mark</th>
                    <td>{{ admission.cutoff }}</td>
                  </tr>
                  <tr>
                    <th>Quota</th>
                    <td>{{ admission.quota }}</td>
                  </tr>
                  <tr>
                    <th>Total Applied</th>
                    <td>{{ admission.tot_apply }}</td>
                  </tr>
                  <tr>
                    <th>Total Passed</th>
                    <td>{{ admission.tot_passed }}</td>
                  </tr>
                  <tr>
                    <th>Total Admitted</th>
                    <td>{{ admission.tot_admitted }}</td>
                  </tr>
                  <tr>
                    <th>Yet to be Admitted</th>
                    <td>{{ admission.yet_to_admit }}</td>
                  </tr>
                </tbody>
              </table>
              <div
                class="alert alert-success"
                v-if="admission.yet_to_admit > 0"
              >
                There are {{ admission.yet_to_admit }} applicant(s) that meet
                the school cut-off mark {{ admission.cutoff }}. <br />
                Click the "Admit Applicant" button bellow to admit the student.
              </div>

              <div class="alert alert-danger" v-else>
                There are not applicant that meet the school cut-off mark that
                are yet to be admitted
              </div>
            </div>
          </div>
        </div>
        <div class="d-block text-right card-footer col-md-12">
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm"
            @click="closeMe"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="btn btn-primary btn-sm"
            v-if="admission.yet_to_admit > 0"
            @click="admitStudent()"
          >
            Admit Student
          </button>
        </div>
      </div>
    </div>
    <div class="col-md-12" v-else>
      <div class="alert alert-danger">
        Sorry, This Screening Test Application active for processing
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    admission: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      errorMsg: "",
    };
  },
  methods: {
    admitStudent() {
      this.loading = true;
      this.loading_text = "Updating applicant admission status. Please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.process.admit_applicant",
            { admission_school_cut_off_id: this.admission.id }
          )
        )
        .then((res) => {
          if (res.data.status) {
            this.$swal("Success", res.data.message, "success");
            this.closeMe();
            this.$emit("applicant-admitted");
          } else {
            this.$swal("Error", res.data.message, "error");
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    closeMe() {
      this.my_modal.hide("admit-student");
    },
  },
  mounted() {
    console.log(this.admission);
  },
};
</script>

<style>
</style>
