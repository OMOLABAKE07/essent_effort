<template>
	<div>
		<div class="card">
			<div class="card-body">
				<table class="table table-hover table-bordered table-sm">
					<thead>
						<tr>
							<th>S/N</th>
							<th>School Name</th>
							<th>Enrollment year</th>
							<th>Graduation Year</th>
							<th>Educational Level</th>
							<th>School Type</th>
							<th>Qualification</th>
							<th>Grade</th>
							<th>Specialization</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(p, i) in current.ogun_teaches" :key="i">
							<td> {{ i + 1 }}</td>
							<td> {{ p.school_name }}</td>
							<td> {{ p.from_year | moment("YYYY") }}</td>
							<td> {{ p.to_year | moment("YYYY") }} </td>
							<td>
								{{ p.education_level }}
							</td>
							<td> {{ p.sch_type }}</td>
							<td> {{ p.qualification }}</td>
							<td> {{ p.grade }}</td>
							<td> {{ p.specialization }}</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
import ImageUpload from "@/Layout/Components/ImageUpload";
export default {
  //   props: {
  //     my_modal: Object,
  //     session_id:Number
  //   },
  props: ["my_modal", "current"],
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    VueMask,
    ImageUpload,
  },
  data() {
    return {
      loading: false,
    };
  },
  methods: {

    closeMe() {
      this.my_modal.hide("view-student");
    },
  },
  mounted() {
  },
};
</script>
