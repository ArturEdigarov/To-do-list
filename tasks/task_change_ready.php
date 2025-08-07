<?php
function task_change_ready($id) {
		$task = R::load('tasks', $id);
		$task->status = 'ready';   
		R::store($task);  
}