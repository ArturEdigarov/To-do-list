<?php
function task_change_unready($id) { 		
		$task = R::load('tasks', $id);
		$task->status = '';   
		R::store($task);
}