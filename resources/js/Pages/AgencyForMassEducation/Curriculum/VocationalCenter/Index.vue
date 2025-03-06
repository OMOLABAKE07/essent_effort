<template>
	<div class="card p-3">
		<div class="row">
			<div class="col-md-5">
				<SubjectBank />
			</div>
			<div class="col-md-7">
				<ProgrammeSubject />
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


export default {
	components: {
		ProgrammeSubject,
		SubjectBank,


	},
	data() {
		return {
			filters: {},
		};
	},
}
</script>

<style></style>
