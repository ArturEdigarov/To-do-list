	<?php
		$tasks = R::findAll('tasks');
			$titleCSSclass = 'todo-item-text';
			if ($task['status'] === 'ready') {
				$titleCSSclass = $titleCSSclass . ' done';
			}
		


	?>	
		
		
		<li class="list-group-item d-flex justify-content-between">
			<span class='<?php echo $titleCSSclass ?>' ><?php echo $task['title']?></span>
			<form class="btn-group">
				<?php
					if ($task['status'] === 'ready') {
						echo '<button name="action" value="back" class="btn btn-outline-dark btn-sm">В работу</button>';
					} else {
						echo '<button name="action" value="ready" class="btn btn-outline-success btn-sm">Выполнено</button>';
					}
				?>
				<input type='hidden' name='id' value='<?php echo $task['id']?>'>
				<button name='action' value='delete' class="btn btn-outline-danger btn-sm">Удалить</button>
			</form>
		</li>
		
