<template>
  <div>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div
      v-if="
        registrations &&
        registrations[0]?.spa_publish == 'yes' &&
        registrations[0]?.head_of_school_publish == 'yes'
      "
    >
      <div class="card-header">
        <div class="card-title pt-3" style="font-size: 18px !important">
          <span v-if="registrations"
            >{{ registrations[0]?.class_name }}
            {{ registrations[0]?.arm_name }}</span
          >
          Result Dossier
        </div>
        <button
          class="btn-actions-pane-right btn btn-lg btn-alternate px-5"
          @click="printBulkResult"
        >
          <span class="fa fa-print mr-3"></span> Print
        </button>
      </div>
      <vue-easy-print tableShow ref="bulkPrint">
        <div>
          <div class="row mt-md-3" v-if="registrations">
            <div class="col-md-12" v-if="registrations[0]?.result_sample">
              <div v-for="reg in registrations" :key="reg.id">
                <div class="col-md-12" v-if="reg?.result_sample == 'Sample 2'">
                  <PryTemplate
                    :registration_id="reg?.id"
                    :type="'no-header'"
                    :multiple_result_payment="multiple_result_payment"
                  />
                  <br /><br />
                  <div style="break-after: page"></div>
                </div>
                <div class="col-md-12" v-if="reg?.result_sample == 'Sample 3'">
                  <JSTemplate
                    :registration_id="reg?.id"
                    :type="'no-header'"
                    :multiple_result_payment="multiple_result_payment"
                  />
                  <br /><br />
                  <div style="break-after: page"></div>
                </div>
                <div class="col-md-12" v-if="reg?.result_sample == 'Sample 4'">
                  <SSTemplate
                    :registration_id="reg?.id"
                    :type="'no-header'"
                    :multiple_result_payment="multiple_result_payment"
                  />
                  <br /><br />
                  <div style="break-after: page"></div>
                </div>
              </div>
            </div>
            <div class="col-md-12" v-else>
              <div class="alert alert-danger">
                <p>
                  There is NO define Result Template for the Selected
                  Registration Session.
                </p>
              </div>
            </div>
          </div>
        </div>
      </vue-easy-print>
    </div>
    <div class="card">
      <div class="card-body">
        <div
          class="row"
          v-if="
            registrations[0]?.spa_publish != 'yes' ||
            registrations[0]?.head_of_school_publish != 'yes'
          "
        >
          <div class="col-sm-12" v-if="registrations[0]?.spa_publish != 'yes'">
            <div class="alert alert-warning">
              <h3>SPA Approval Notification</h3>
              <p>
                This Student Report Sheet is not available at the moment due to
                the fact that the SPA have not approved all the scores
              </p>
            </div>
          </div>
          <div
            class="col-sm-12"
            v-if="registrations[0]?.head_of_school_publish != 'yes'"
          >
            <div class="alert alert-warning">
              <h3>HoS Approval Notification</h3>
              <p>
                This Student Report Sheet is not available at the moment due to
                the fact that the School Head have not Published all the scores
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import JSTemplate from "@/Pages/Result/Dossier/Templates/JSTemplate";
import SSTemplate from "@/Pages/Result/Dossier/Templates/SSTemplate";
import PryTemplate from "@/Pages/Result/Dossier/Templates/PryTemplate";
import Main from "@/Layout/Wrappers/baseLayout";
import vueEasyPrint from "vue-easy-print";

export default {
  components: {
    VueElementLoading,
    Spinner,
    toastr,
    PryTemplate,
    JSTemplate,
    SSTemplate,
    "vue-easy-print": vueEasyPrint,
  },
  props: ["class_description_id", "school_id", "session_term_id"],
  data() {
    return {
      my_reg_terms: [],
      refresh_key: 0,
      registrations: {},
      loading: false,
      filters: {
        registration: false,
      },
      multiple_result_payment: [],
    };
  },
  methods: {
    getClassStudentsRegistration() {
      this.loading = true;
      axios
        .post(route("result.client.dossier.all_class_student_reg"), {
          class_description_id: this.class_description_id,
          school_id: this.school_id,
          session_term_id: this.session_term_id,
        })
        .then((res) => {
          this.registrations = res.data;
          this.getResultPayment();
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    printBulkResult() {
      this.refresh_key = 0;
      this.$refs.bulkPrint.print();
    },
    async getResultPayment() {
      try {
        const res = await axios.get(
          route("result.client.dossier.check_result_payment_status_bulk", {
            session_term_id: this.session_term_id,
            class_school_id: this.registrations[0]?.class_school_id,
          })
        );

        this.multiple_result_payment = res.data.multiple_result_payment;

        // this.multiple_result_payment = res.data.multiple_result_payment;
        console.log(this.multiple_result_payment, 9992);
        console.log(res.data, 888);
      } catch (err) {
        console.error(err);
      }
    },
  },
  mounted() {
    this.getClassStudentsRegistration();
    eventBus.$on("PaymentSuccessful", () => {
      this.getResultPayment();
    });
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
@media print {
  @page {
    margin: 0 !important;
  }
  .card {
    box-shadow: none !important;
  }
  .card-body {
    margin: 10px 0 0 !important;
    padding: 0 !important;
  }
}
</style>
