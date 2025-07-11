<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale" color="var(--primary)" />
        <div>
            <form @submit.prevent="makePayment">
                <div class="card">
                    <div class="card-body">
                        <div class="col-md-12 mb-2">
                            <div class="alert alert-warning">
                                <h5><strong>NOTE</strong> This is a paid service</h5>
                                <p>
                                    You are required to pay a sum
                                    <strong>₦{{ check_amount && check_amount.amount }}</strong>
                                    per applicant.
                                </p>
                                <p>click Proceed to Payment to begin process.</p>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-block btn-primary">
                            Proceed to Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMeTwo">
                Close
            </button>
        </div>
    </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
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
    props: [
        "my_modal",
        "applicant",
        "user_id",
        "session_term_id",
        "check_amount"
    ],
    components: {
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
    },
    data() {
        return {
            loading: false,
            loading_text: "",
            transactions: {},
            errorMsg: "",
        };
    },
    methods: {
        makePayment() {
            axios
                .post(route("result.client.dossier.create_transaction"), {
                    user_id: this.user_id,
                    session_term_id: this.session_term_id,
                })
                .then((res) => {
                    this.makeSkoolPayPayment(res.data);
                })
                .catch((err) => {
                    // this.$swal("Error", err.response.data.message, "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        closeMeTwo() {
            this.$bvModal.hide("print-bece-dossier2");
        },
    },
    mounted() {
        eventBus.$on('PaymentSuccessful', () => {
            toastr["success"]("Payment Successful", "Success");
            this.closeMeTwo();
        })

        eventBus.$on('PaymentFailed', () => {
            this.$swal("Error", "Payment not Successful", "error");
        })
    },
};
</script>

<style></style>