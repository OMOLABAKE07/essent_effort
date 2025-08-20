<template>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Result Dossier</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Registered Session-Term</span>
                        </div>
                        <select class="form-control custom-select" v-model="filters.registration"
                            @change="loadResultTemplateContructor">
                            <option value="">-- Select --</option>
                            <option v-for="reg in my_reg_terms" :key="reg.id" :value="reg">
                                {{
                                    reg.session_term.session.session_name +
                                    " - " +
                                    reg.session_term.term.term_name
                                }}
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <!-- :multiple_result_payment="multiple_result_payment" -->
            <div class="row mt-3" v-if="filters.registration">
                <div class="col-md-12" v-if="filters.registration.result_sample">
                    <TemplateConstructor :registration_data="filters.registration" :result_payment="result_payment"
                        :check_amount="check_amount" :user_id="id"
                        :session_term_id="filters.registration.session_term.id" :key="refresh_key" />
                </div>
                <div class="col-md-12" v-else>
                    <div class="alert alert-danger">
                        <p>
                            There is NO define Result Template for the Selected Registration
                            Session.
                        </p>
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
import TemplateConstructor from "../../Dossier/Templates/Index.vue";
import Main from "@/Layout/Wrappers/baseLayout";

export default {
    components: {
        VueElementLoading,
        Spinner,
        toastr,
        TemplateConstructor,
    },
    // props: {
    //     user_id: String,
    // },
    props: ['id', 'sessTermId', 'schoolId'],

    data() {
        return {
            my_reg_terms: [],
            refresh_key: 0,
            filters: {
                registration: false,
            },
            result_payment: null,
            check_amount: {},
            multiple_result_payment: {}
        };
    },
    methods: {
        getUserRegistration() {
            axios
                .get(
                    route("result.client.dossier.student_reg", { user_id: this.id })
                )
                .then((res) => {
                    if (res.data.status) {
                        this.my_reg_terms = res.data.data;
                    }
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => { });
        },

        async getResultPayment() {
            if (this.filters.registration) {
                const session_term_id = this.filters.registration.session_term.id || sessTermId;

                try {
                    const res = await axios.get(
                        route("result.client.dossier.check_result_payment_status", {
                            user_id: this.id,
                            session_term_id: session_term_id,
                        })
                    );

                    this.result_payment = res.data.data;
                    this.check_amount = res.data.get_amount;
                    // this.multiple_result_payment = res.data.multiple_result_payment;
                } catch (err) {
                    console.error(err);
                }
            } else {
                console.warn("No registration selected");
            }
        },
        async loadResultTemplateContructor() {
            await this.getResultPayment();
            this.refresh_key += 1;
        },
    },
    mounted() {
        // console.log(this.user_id);
        this.getUserRegistration();
        eventBus.$on('PaymentSuccessful', () => {
            this.getResultPayment()
        })
    },
    layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>