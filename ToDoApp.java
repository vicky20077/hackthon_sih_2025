import javafx.application.Application;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.geometry.Insets;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.input.KeyCode;
import javafx.scene.layout.*;
import javafx.stage.Stage;
public class ToDoApp extends Application {
private ObservableList<String> tasks;
private Label statusLabel;
@Override
public void start(Stage primaryStage)
{
primaryStage.setTitle("To-Do List");
MenuBar menuBar = new MenuBar();
Menu fileMenu = new Menu("File");
MenuItem exitItem = new MenuItem("Exit");
exitItem.setOnAction(e -> primaryStage.close());
fileMenu.getItems().add(exitItem);
menuBar.getMenus().add(fileMenu);
tasks = FXCollections.observableArrayList();
ListView<String> taskList = new ListView<>(tasks);
taskList.setPrefHeight(200);
TextField taskInput = new TextField();
taskInput.setPromptText("Enter a task");
Button addBtn = new Button("Add");
Button removeBtn = new Button("Remove");
statusLabel = new Label("Welcome! Add a new task.");
addBtn.setOnAction(e -> {
    String task = taskInput.getText().trim();
if (!task.isEmpty()) {
tasks.add(task);
taskInput.clear();
statusLabel.setText("Task added!");
} else {
statusLabel.setText("Please enter a task.");
}
});
removeBtn.setOnAction(e -> removeSelected(taskList));
taskList.setOnKeyPressed(e -> {
if (e.getCode() == KeyCode.DELETE) {
    removeSelected(taskList);
}
});
HBox inputBox = new HBox(10, taskInput, addBtn, removeBtn);
inputBox.setPadding(new Insets(10));
HBox.setHgrow(taskInput, Priority.ALWAYS);
VBox mainLayout = new VBox(menuBar, taskList, inputBox, statusLabel);
mainLayout.setSpacing(10);
mainLayout.setPadding(new Insets(10));
VBox.setVgrow(taskList, Priority.ALWAYS);
Scene scene = new Scene(mainLayout, 420, 320);
primaryStage.setScene(scene);
primaryStage.show();
}
private void removeSelected(ListView<String> taskList) {
String selected = taskList.getSelectionModel().getSelectedItem();
if (selected != null) {
tasks.remove(selected);
statusLabel.setText("Task removed.");
} else {
statusLabel.setText("No task selected.");
}
}
public static void main(String[] args) {
launch(args);
}
}