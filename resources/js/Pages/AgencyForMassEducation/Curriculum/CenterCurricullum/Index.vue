<template>
	<div class="card p-3">
		<div class="row">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div :class="center_types.length > 1 ? 'col-lg-5' : 'col-md-5'">
				<SubjectBank :centerType="centerType" />
			</div>
			<div :class="center_types.length > 1 ? 'col-lg-7' : 'col-md-7'">
				<ProgrammeSubject :centerType="centerType" />
			</div>
		</div>
		<b-modal id="edit-term" hide-footer title="Edit Term">
			<Edit :my_modal="$bvModal" />
		</b-modal>
		<b-modal id="delete-term" hide-footer title="Delete Term">
			<Edit :my_modal="$bvModal" />
		</b-modal>
	</div>
</template>
<script>
import ProgrammeSubject from './ProgrammeSubject/Index.vue';
import SubjectBank from './SubjectBank/Index.vue';
import VueElementLoading from "vue-element-loading";



export default {
	components: {
		VueElementLoading,
		ProgrammeSubject,
		SubjectBank,



	},
	props: {
		centerType: {
			type: Object,
			required: true,
		},
	},
	data() {
		return {
			userTypeId: 1,
			programmes: [],
			loading: false,
			center_types: [],
		};
	},
}
</script>

<style></style>
