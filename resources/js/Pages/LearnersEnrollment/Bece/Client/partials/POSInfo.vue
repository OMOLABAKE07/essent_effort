<template>
  <div class="main-card card">
    <form action="" @submit.prevent="uploadStudentData" enctype="multipart/form-data">
        <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
        />
        <div class="text-center">
            <img :src="payment_proof.proof_of_payment" alt="">
        </div>
        <table class="table table-hover table-bordered">
            <tr>
                <th>Payment Transaction Id</th>
                <th>{{ payment_proof.transaction_batch_id }}</th>
            </tr>
            <tr>
                <th>Payment Code</th>
                <th>{{ payment_proof.pay_code }}</th>
            </tr>
            <tr>
                <th>No of Student</th>
                <th>{{ payment_proof.no_of_student }}</th>
            </tr>
            <tr>
                <th>Status</th>
                <th>
                    <div
                          class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{
                            'badge-info': payment_proof.transaction_status == 'pending',
                            'badge-success': payment_proof.transaction_status == 'approved',
                            'badge-danger': payment_proof.transaction_status == 'declined',
                          }"
                        >
                          {{ payment_proof.transaction_status }}
                        </div>
                </th>
            </tr>
        </table> 
        <div class="row">
            <div class="col-6 py-4 px-5">
                <button class="btn btn-secondary  " @click.prevent="closeMe">Cancel</button>
            </div>
            <div class="col-6">
                <div class="container py-4 text-right" v-if="payment_proof.transaction_status == 'pending'">
                    <button class="btn text-white btn-danger" @click.prevent="declineProof" type="submit">Decline</button>
                    <button class="btn text-white btn-success" @click.prevent="$bvModal.show('approve-pos')" type="submit">Approve</button>
                </div>        
            </div>
        </div>
    </form>

    <b-modal
        id="approve-pos"
        hide-footer
        title="Manage School Admin"
        size="lg"
      >
        <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
             />
              <div class="card-body alert alert-warning">
                <form action="" @submit.prevent="approveProof" enctype="multipart/form-data">
                  <h5 class="text-center mb-2">This action will <strong>Approve all student's in this batch payment</strong> </h5>
                  <h6>This action is IRREVERSIBLE. Do you still want to <strong>Approve Payment</strong>? if yes,</h6>
                    <div class="my-3">
                        <div class="row">
                            <div class="col-12">
                               <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text">Enter Password</span>
                                    </div>
                                    <input type="password" v-model="payment_proof.password" required id="" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="container py-0 pt-2 text-right">
                        <button type="button" class="btn text-warning" @click="closeMe">Cancel</button>
                        <button class="btn text-white btn-warning" type="submit">Approve Payment</button>
                    </div>
                </form>
            </div>
      </b-modal>

  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    payment_proof : Object 
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      form: {},
      schools: {},
      errorMsg: ''
    };
  },
  methods: {
      getAvailableSchools(form_number){
      this.loading = true
      axios
          .get(form_number+'/available_schools')
          .then((res) => {
            this.schools = res.data;
          })
          .catch((err) => {
            this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => { this.loading = false })
    },
      changeSchool(form_number){
         this.loading = true
          axios
          .post(this.id+'/change_school', this.form)
          .then((res) => {
            toastr["success"]("School Changed Successfully", "Success");
            this.$emit('schoolChanged');
            this. closeMe(); 
          })
          .catch((err) => {
            this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => { this.loading = false })
      },
    closeMe() {
        this.my_modal.hide("pos-proof");
        },

    approveProof() {
        this.loading = true;
        this.$swal({
        icon: "warning",
        title: "Approve Transaction",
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
           let uri = this.route('admission.client.bece.pos-verify.approve')
          axios
            .post(uri, this.payment_proof)
            .then((res) => {
               toastr["success"]("Students Imported successfully", "Success");
               this.$emit('student-imported')
               this.closeMe();
            })
            .catch((err) => {
                // console.log(err.response.data.message);
                 toastr["error"](err.response.data.message, "Success");
            })
            .finally(() => {
              this.loading = false
            })
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    declineProof() {
        this.$swal({
        icon: "warning",
        title: "Decline Transaction",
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
           let uri = this.route('admission.client.bece.pos-verify.decline')
          axios
            .post(uri, this.payment_proof)
            .then((res) => {
               toastr["success"]("Transaction Declined", "Success");
               this.$emit('student-imported')
               this.closeMe();
            })
            .catch((err) => {
            })
            .finally(() => {
              this.loading = false
            })
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    },
    mounted () {
        this.payment_proof.password = "";
    }

 
};
</script>

<style>
</style>
