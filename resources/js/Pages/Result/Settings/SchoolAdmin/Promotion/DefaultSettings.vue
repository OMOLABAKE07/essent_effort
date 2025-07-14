<template>
    <div class="card">
        <div class="card-body">
            <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
            />
            <div v-if="settings && settings.cummulative_mark">
                <div class="table-info py-3 px-4">
                    <h5><b>Programme:</b> {{settings.cummulative_mark.programme.name}}</h5>
                    <h5><b>Session:</b> {{settings.cummulative_mark.session.session_name}}</h5>
                </div>
                <div class="py-4 px-2">
                    <h4>
                        Cummulative Mark: <b>{{settings.cummulative_mark.cummulative_mark}}%</b>
                    </h4>
                </div>
            </div>
            <div v-else>
                <div class="table-info py-3 px-4">
                    <h5><b>Programme:</b> {{settings.programme.name}}</h5>
                    <h5><b>Session:</b> {{settings.session.session_name}}</h5>
                </div>
                <div class="py-4 px-2">
                    <table
                    class="
                        table
                        table-sm
                        table-striped
                        table-bordered
                        table-hover
                        table-responsive-sm
                    "
                    >
                    <thead>
                        <tr>
                        <th width="5%">#</th>
                        <th width="15%">Subject Type</th>
                        <th width="15%">Total Subjects</th>
                        <th width="15%">Pass Mark</th>
                        <th width="50%">Subjects</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td>1</td>
                        <td>Compulsory</td>
                        <td v-if="compulsory.total_subj" class="text-center">
                            {{ compulsory.total_subj }}
                        </td>
                        <td v-else class="text-center">-</td>
                        <td v-if="compulsory.pass_mark" class="text-center">
                            {{ compulsory.pass_mark }}
                        </td>
                        <td v-else class="text-center">-</td>
                        <td v-if="compulsory.subjects.length">
                            <small v-for="(sub, index) in compulsory.subjects" :key="index">
                            <b-badge variant="secondary">{{ sub.subject_name }}</b-badge>
                            &nbsp;
                            </small>
                        </td>
                        <td v-else>
                            <small>
                            <b-badge variant="warning">No Subject Selected</b-badge>
                            &nbsp;
                            </small>
                        </td>
                        </tr>
                        <tr>
                        <td>2</td>
                        <td>Elective</td>
                        <td v-if="elective.total_subj" class="text-center">
                            {{ elective.total_subj }}
                        </td>
                        <td v-else class="text-center">-</td>
                        <td v-if="elective.pass_mark" class="text-center">
                            {{ elective.pass_mark }}
                        </td>
                        <td v-else class="text-center">-</td>
                        <td v-if="elective.subjects.length">
                            <small v-for="(sub, index) in elective.subjects" :key="index">
                            <b-badge variant="secondary">{{ sub.subject_name }}</b-badge>
                            &nbsp;
                            </small>
                        </td>
                        <td v-else>
                            <small>
                            <b-badge variant="warning">No Subject Selected</b-badge>
                            &nbsp;
                            </small>
                        </td>
                        </tr>
                        <tr>
                        <td>3</td>
                        <td>Trade</td>
                        <td v-if="trade.total_subj" class="text-center">
                            {{ trade.total_subj }}
                        </td>
                        <td v-else class="text-center">-</td>
                        <td v-if="trade.pass_mark" class="text-center">
                            {{ trade.pass_mark }}
                        </td>
                        <td v-else class="text-center">-</td>
                        <td v-if="trade.subjects.length">
                            <small v-for="(sub, index) in trade.subjects" :key="index">
                            <b-badge variant="secondary">{{ sub.subject_name }}</b-badge>
                            &nbsp;
                            </small>
                        </td>
                        <td v-else>
                            <small>
                            <b-badge variant="warning">No Subject Selected</b-badge>
                            &nbsp;
                            </small>
                        </td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr'
export default {
    props: {
        prog_id: '',
        ses_id: ''
    },
    components: {
        VueElementLoading
    },
    mounted() {
        this.fetchDefaultSettings()
    },
    data() {
        return {
            loading: false,
            settings: {},
            compulsory:{
              total_subj:'',
              pass_mark:'',
              subjects:[]
            },
            elective:{
                total_subj:'',
                pass_mark:'',
                subjects:[]
            },
            trade:{
                total_subj:'',
                pass_mark:'',
                subjects:[]
            },
        }
    },
    methods: {
        fetchDefaultSettings() {
            this.loading = true;
            axios
                .post(
                    this.route("result.promotion.spa.default.fetch", {
                        progId: this.prog_id,
                        sessId: this.ses_id
                    })
                )
                .then((res) => {
                    this.settings = res.data;
                    if (this.settings.compulsory) {
                        this.compulsory = this.settings.compulsory;
                    }
                    if(this.settings.elective){
                        this.elective = this.settings.elective;
                    }
                    if(this.settings.trade){
                        this.trade = this.settings.trade;
                    }
                    this.loading = false;
                })
                .catch((err) => {
                    toastr.error("An error occured. Please, try again");
                    this.loading = false;
                });
        }
    }
}
</script>
